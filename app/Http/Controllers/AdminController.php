<?php
namespace App\Http\Controllers;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AdminController extends Controller {
    const EXT = ['apk','aab','exe','msi','msix','zip','rar','7z','xlsm','xlsx','xlsb','ino','pdf','txt'];

    public function loginForm() { return view('admin.login'); }
    public function login(Request $r) {
        $pw = (string) config('apphub.password');
        if ($pw !== '' && hash_equals($pw, (string) $r->password)) {
            $r->session()->regenerate();
            session(['admin' => true]);
            return redirect('/admin/projects');
        }
        return back()->withErrors(['password' => 'Wrong password.']);
    }
    public function logout(Request $r) { $r->session()->flush(); return redirect('/'); }

    public function index() { return view('admin.index', ['projects' => Project::latest()->get()]); }
    public function create() { return view('admin.form', ['p' => new Project]); }
    public function store(Request $r) {
        $p = new Project;
        $p->slug = $this->slug($r->name);
        return $this->save($r, $p);
    }
    public function edit(Project $project) { return view('admin.form', ['p' => $project]); }
    public function update(Request $r, Project $project) { return $this->save($r, $project); }
    public function destroy(Project $project) {
        if ($project->file_path) @unlink(public_path($project->file_path));
        $project->delete();
        return redirect('/admin/projects');
    }

    private function save(Request $r, Project $p) {
        $d = $r->validate([
            'name' => 'required|max:120', 'type' => 'required|in:' . implode(',', array_keys(Project::TYPES)),
            'description' => 'required', 'version' => 'nullable|max:30',
            'external_url' => 'nullable|url', 'source_url' => 'nullable|url', 'file' => 'nullable|file',
        ]);
        $p->fill([
            'name' => $d['name'], 'type' => $d['type'], 'description' => $d['description'],
            'version' => $d['version'] ?? null, 'external_url' => $d['external_url'] ?? null,
            'source_url' => $d['source_url'] ?? null, 'published' => $r->boolean('published'),
        ]);
        if ($f = $r->file('file')) {
            $ext = strtolower($f->getClientOriginalExtension());
            abort_unless(in_array($ext, self::EXT), 422, 'File type not allowed.');
            $size = $f->getSize();
            $name = Str::random(8) . '-' . Str::slug(pathinfo($f->getClientOriginalName(), PATHINFO_FILENAME)) . '.' . $ext;
            $f->move(public_path('uploads'), $name);
            if ($p->file_path) @unlink(public_path($p->file_path));
            $p->file_path = 'uploads/' . $name;
            $p->file_size = $size > 1048576 ? round($size / 1048576, 1) . ' MB' : round($size / 1024) . ' KB';
        }
        $p->save();
        return redirect('/admin/projects');
    }
    private function slug(string $n): string {
        $s = $base = Str::slug($n) ?: 'project'; $i = 2;
        while (Project::where('slug', $s)->exists()) $s = $base . '-' . $i++;
        return $s;
    }
}
