<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\SiteContent;
use App\Support\Site;
use Illuminate\Http\Request;

/** Super-admin editor for the public website content stored in `site_contents`. */
class SiteContentController extends Controller
{
    public const LABELS = [
        'brand' => 'Brand, title and footer text', 'nav' => 'Top menu', 'hero' => 'Home: hero section',
        'home_stats' => 'Home: statistics strip', 'home' => 'Home: section headings and call-to-action',
        'modules' => 'HRM / CRM / ERP module tabs', 'module_samples' => 'Module preview samples',
        'module_sample_note' => 'Module preview note', 'features' => 'Feature cards', 'steps' => 'Workflow steps',
        'faq' => 'FAQ', 'solutions' => 'Solutions by department', 'values' => 'About: values',
        'pages' => 'Page headings, Privacy, Terms and Contact text', 'contact_email' => 'Contact email address',
    ];

    private function keyOrFail(string $key): string
    {
        abort_unless(array_key_exists($key, Site::defaults()), 404);
        return $key;
    }

    public function index()
    {
        $rows = SiteContent::pluck('updated_at', 'key');
        return view('admin.site', ['labels' => self::LABELS, 'keys' => array_keys(Site::defaults()), 'rows' => $rows]);
    }

    public function edit(string $key)
    {
        $this->keyOrFail($key);
        $v = Site::get($key);
        return view('admin.site-edit', [
            'key' => $key, 'label' => self::LABELS[$key] ?? $key, 'scalar' => is_scalar($v),
            'text' => is_scalar($v) ? (string) $v : json_encode($v, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT),
        ]);
    }

    public function update(Request $req, string $key)
    {
        $this->keyOrFail($key);
        $req->validate(['value' => 'present|string|max:200000']);
        $default = Site::defaults()[$key];
        $raw = (string) $req->input('value');

        if (is_scalar($default)) {
            $value = $raw;
        } else {
            $value = json_decode($raw, true);
            if (json_last_error() !== JSON_ERROR_NONE) {
                return back()->withInput()->withErrors(['value' => 'Invalid JSON: ' . json_last_error_msg()]);
            }
            if ($err = $this->shape($default, $value, $key)) {
                return back()->withInput()->withErrors(['value' => $err]);
            }
        }

        $this->save($key, $value);
        AuditLog::log('update', 'website', null, 'Edited website section: ' . $key);
        return redirect()->route('admin.site')->with('ok', 'Saved. The public site now shows the new content.');
    }

    public function reset(string $key)
    {
        $this->keyOrFail($key);
        $this->save($key, Site::defaults()[$key]);
        AuditLog::log('update', 'website', null, 'Reset website section to default: ' . $key);
        return redirect()->route('admin.site')->with('ok', 'Section restored to its original content.');
    }

    private function save(string $key, $value): void
    {
        SiteContent::updateOrCreate(['key' => $key], [
            'value' => json_encode($value, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT),
        ]);
        Site::forget();
    }

    /** Make sure an edit keeps the structure the public pages depend on. Returns an error message or null. */
    private function shape($default, $given, string $path): ?string
    {
        if (is_array($default) && !array_is_list($default)) {
            if (!is_array($given) || array_is_list($given)) {
                return "“{$path}” must be an object { ... }.";
            }
            foreach ($default as $k => $d) {
                if (!array_key_exists($k, $given)) {
                    return "Missing “{$k}” in “{$path}”.";
                }
                if ($e = $this->shape($d, $given[$k], "{$path}.{$k}")) {
                    return $e;
                }
            }
            return null;
        }
        if (is_array($default)) {
            if (!is_array($given) || !array_is_list($given)) {
                return "“{$path}” must be a list [ ... ].";
            }
            foreach ($given as $i => $item) {
                if (isset($default[0]) && ($e = $this->shape($default[0], $item, "{$path}[{$i}]"))) {
                    return $e;
                }
            }
            return null;
        }
        return is_array($given) ? "“{$path}” must be a single value, not a list or object." : null;
    }
}