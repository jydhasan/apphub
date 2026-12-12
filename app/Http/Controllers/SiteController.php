<?php
namespace App\Http\Controllers;
use App\Models\Project;
use Illuminate\Http\Request;

class SiteController extends Controller {
    public function index(Request $r) {
        $q = Project::where('published', true)->latest();
        if ($r->filled('type')) $q->where('type', $r->type);
        if ($r->filled('q')) {
            $s = '%' . $r->q . '%';
            $q->where(fn($w) => $w->where('name', 'like', $s)->orWhere('description', 'like', $s));
        }
        return view('index', ['projects' => $q->paginate(12)->withQueryString()]);
    }
    public function show(string $slug) {
        return view('show', ['p' => Project::where('slug', $slug)->where('published', true)->firstOrFail()]);
    }
    public function download(string $slug) {
        $p = Project::where('slug', $slug)->where('published', true)->firstOrFail();
        $p->increment('downloads');
        if ($p->file_path && is_file(public_path($p->file_path))) {
            return response()->download(public_path($p->file_path));
        }
        abort_unless($p->external_url, 404);
        return redirect()->away($p->external_url);
    }
}
