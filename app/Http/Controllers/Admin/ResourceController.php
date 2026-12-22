<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Support\Media;
use App\Support\Site;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;

class ResourceController extends Controller
{
    private function cfg(string $resource): array
    {
        $cfg = config('admin.resources.'.$resource);
        abort_unless($cfg, 404);

        return $cfg + ['key' => $resource];
    }

    public function index(Request $request, string $resource)
    {
        $cfg = $this->cfg($resource);
        $model = $cfg['model'];

        $q = $model::query();
        if (! empty($cfg['with'])) {
            $q->with($cfg['with']);
        }
        if (! empty($cfg['scope'])) {
            $q->where($cfg['scope']);
        }
        if ($term = trim((string) $request->query('q'))) {
            $q->where(function ($w) use ($cfg, $term) {
                foreach ($cfg['search'] ?? [] as $col) {
                    $w->orWhere($col, 'like', '%'.$term.'%');
                }
            });
        }
        foreach ($cfg['filters'] ?? [] as $flt) {
            if ($request->filled($flt[0])) {
                $q->where($flt[0], $request->query($flt[0]));
            }
        }
        $order = $cfg['order'] ?? 'id';
        $q->orderBy($order, in_array($order, ['sort']) ? 'asc' : 'desc');

        $items = $q->paginate(20)->withQueryString();
        $filters = collect($cfg['filters'] ?? [])->map(fn ($f) => ['field' => $f[0], 'label' => $f[1], 'options' => $f[2]::orderBy($f[3])->pluck($f[3], 'id')]);

        return view('admin.resource.index', compact('cfg', 'items', 'filters') + ['term' => $term]);
    }

    public function create(string $resource)
    {
        $cfg = $this->cfg($resource);

        return view('admin.resource.form', ['cfg' => $cfg, 'item' => null, 'values' => $this->defaultValues($cfg)]);
    }

    public function edit(string $resource, int $id)
    {
        $cfg = $this->cfg($resource);
        $item = $cfg['model']::findOrFail($id);

        return view('admin.resource.form', ['cfg' => $cfg, 'item' => $item, 'values' => $this->itemValues($cfg, $item)]);
    }

    public function store(Request $request, string $resource)
    {
        $cfg = $this->cfg($resource);
        $data = $this->collect($request, $cfg) + ($cfg['defaults'] ?? []);
        $data = $this->withSlug($cfg, $data, null);
        $item = $cfg['model']::create($data);
        $this->afterSave($resource, $item, 'created');

        return redirect()->route('admin.resource.index', $resource)->with('success', $cfg['singular'].' created.');
    }

    public function update(Request $request, string $resource, int $id)
    {
        $cfg = $this->cfg($resource);
        $item = $cfg['model']::findOrFail($id);
        $data = $this->collect($request, $cfg, $item);
        $data = $this->withSlug($cfg, $data, $item);
        $item->update($data);
        $this->afterSave($resource, $item, 'updated');

        return redirect()->route('admin.resource.index', $resource)->with('success', $cfg['singular'].' updated.');
    }

    public function destroy(string $resource, int $id)
    {
        $cfg = $this->cfg($resource);
        $item = $cfg['model']::findOrFail($id);
        $item->delete();
        $this->afterSave($resource, $item, 'deleted');

        return back()->with('success', $cfg['singular'].' deleted.');
    }

    private function afterSave(string $resource, $item, string $verb): void
    {
        ActivityLog::record('admin.'.$verb, $resource.' #'.$item->getKey().' '.$verb);
        cache()->forget('nav.categories');
        cache()->forget('nav.categories.v2');
        cache()->forget('nav.services');
        cache()->forget('nav.services.v2');
        cache()->forget('nav.pages');
        cache()->forget('nav.pages.v2');
        cache()->forget('nav.brand.v2');
        Site::forget();
    }

    private function defaultValues(array $cfg): array
    {
        $v = [];
        foreach ($cfg['fields'] as $f) {
            $v[$f['name']] = $f['default'] ?? ($f['type'] === 'checkbox' ? false : '');
        }

        return $v;
    }

    private function itemValues(array $cfg, $item): array
    {
        $v = [];
        foreach ($cfg['fields'] as $f) {
            $raw = $item->{$f['name']};
            $v[$f['name']] = match ($f['type']) {
                'lines' => implode("\n", (array) $raw),
                'pairs' => collect((array) $raw)->map(fn ($p) => ($p['title'] ?? '').' | '.($p['text'] ?? ''))->implode("\n"),
                'specs' => collect((array) $raw)->map(fn ($val, $k) => $k.': '.$val)->implode("\n"),
                'datetime' => $raw ? $raw->format('Y-m-d\TH:i') : '',
                'checkbox' => (bool) $raw,
                default => $raw,
            };
        }

        return $v;
    }

    private function collect(Request $request, array $cfg, $item = null): array
    {
        $rules = [];
        foreach ($cfg['fields'] as $f) {
            $r = [];
            $r[] = ! empty($f['required']) ? 'required' : 'nullable';
            $r[] = match ($f['type']) {
                'number' => 'integer',
                'decimal' => 'numeric',
                'email' => 'email',
                'image' => 'string',
                'checkbox' => 'boolean',
                'datetime' => 'date',
                default => 'string',
            };
            if ($f['type'] === 'image') {
                $rules[$f['name'].'_file'] = 'nullable|image|max:4096';
            }
            $rules[$f['name']] = $r;
        }
        $request->validate($rules);

        $data = [];
        foreach ($cfg['fields'] as $f) {
            $name = $f['name'];
            $in = $request->input($name);
            $data[$name] = match ($f['type']) {
                'checkbox' => $request->boolean($name),
                'number' => ($in === null || $in === '') ? (($f['required'] ?? false) ? 0 : (in_array($name, ['sort', 'stock_qty', 'reading_time']) ? 0 : null)) : (int) $in,
                'decimal' => ($in === null || $in === '') ? null : (float) $in,
                'lines' => array_values(array_filter(array_map('trim', preg_split('/\r?\n/', (string) $in)))),
                'pairs' => collect(preg_split('/\r?\n/', (string) $in))->map(fn ($l) => trim($l))->filter()->map(function ($l) {
                    [$t, $x] = array_pad(array_map('trim', explode('|', $l, 2)), 2, '');

                    return ['title' => $t, 'text' => $x];
                })->values()->all(),
                'specs' => collect(preg_split('/\r?\n/', (string) $in))->map(fn ($l) => trim($l))->filter()->mapWithKeys(function ($l) {
                    [$k, $val] = array_pad(array_map('trim', explode(':', $l, 2)), 2, '');

                    return [$k => $val];
                })->all(),
                'datetime' => $in ? \Carbon\Carbon::parse($in) : ($name === 'published_at' ? now() : null),
                'image' => $this->image($request, $name, $in, $cfg['key'], $item),
                default => ($in === '' ? null : $in),
            };
        }
        // drop null required-by-db string columns so DB defaults apply
        return Arr::where($data, fn ($v, $k) => ! ($v === null && in_array($k, ['condition', 'type', 'author', 'category', 'is_active', 'icon_default'])));
    }

    private function image(Request $request, string $name, $typed, string $resource, $item)
    {
        if ($request->hasFile($name.'_file')) {
            return Media::upload($request->file($name.'_file'), $resource);
        }
        if ($request->boolean($name.'_remove')) {
            return null;
        }
        if ($typed !== null && $typed !== '') {
            return $typed;
        }

        return $item?->getRawOriginal($name);
    }

    private function withSlug(array $cfg, array $data, $item): array
    {
        $hasSlug = collect($cfg['fields'])->contains('name', 'slug') || array_key_exists('slug', $data);
        if (! $hasSlug) {
            return $data;
        }
        $from = $cfg['slug_from'] ?? 'title';
        $from = isset($data[$from]) ? $from : (isset($data['name']) ? 'name' : 'title');
        $base = Str::slug(($data['slug'] ?? null) ?: ($data[$from] ?? Str::random(6)));
        $slug = $base;
        $i = 2;
        $model = $cfg['model'];
        while ($model::where('slug', $slug)->when($item, fn ($q) => $q->where('id', '!=', $item->id))->exists()) {
            $slug = $base.'-'.$i++;
        }
        $data['slug'] = $slug;

        return $data;
    }
}
