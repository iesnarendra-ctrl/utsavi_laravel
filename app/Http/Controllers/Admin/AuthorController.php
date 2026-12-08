<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Author;
use App\Models\Blog;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

// Blog authors (added 2026-12-04). Plain forms with redirects (no AJAX).
class AuthorController extends Controller
{
    private $dir = 'author_images';

    public function index()
    {
        $authors = Author::withCount('blogs')->orderBy('is_default', 'DESC')->orderBy('name', 'ASC')->get();
        return view('admin.pages.authors', ['authors' => $authors, 'head' => 'Authors']);
    }

    public function create()
    {
        return view('admin.pages.addauthor', ['head' => 'Add Author']);
    }

    public function edit($id)
    {
        $get_record = Author::find($id);
        if (!$get_record) {
            return redirect()->route('admin.authors');
        }
        return view('admin.pages.addauthor', ['get_record' => $get_record, 'head' => 'Edit Author']);
    }

    private function save(Request $request, $author = null)
    {
        $id = $author ? $author->id : 'NULL';
        $request->merge(['slug' => Str::slug($request->input('slug') ?: $request->input('name'))]);
        $request->validate([
            'name' => 'required|max:150',
            'slug' => 'required|max:180|unique:authors,slug,' . $id,
            'designation' => 'nullable|max:190',
            'photo_file' => 'nullable|mimes:jpeg,jpg,png,webp|max:2048',
            'short_bio' => 'nullable|max:600',
        ]);
        $data = $request->only(['name', 'slug', 'designation', 'short_bio', 'full_bio', 'expertise', 'languages', 'social_links']);
        $data['status'] = $request->input('status') == '0' ? 0 : 1;
        $data['is_default'] = $request->boolean('is_default') ? 1 : 0;
        if ($request->hasFile('photo_file')) {
            $f = $request->file('photo_file');
            if (!is_dir(public_path($this->dir))) {
                @mkdir(public_path($this->dir), 0755, true);
            }
            $name = $data['slug'] . '-' . time() . '.' . strtolower($f->getClientOriginalExtension());
            $f->move(public_path($this->dir), $name);
            $data['photo'] = $this->dir . '/' . $name;
        }
        if ($author) {
            $author->update($data);
        } else {
            $author = Author::create($data);
        }
        if ($author->is_default) {
            Author::where('id', '<>', $author->id)->update(['is_default' => 0]);
        } elseif (!Author::where('is_default', 1)->exists()) {
            // there must always be one default author
            $author->update(['is_default' => 1]);
        }
        return $author;
    }

    public function store(Request $request)
    {
        $this->save($request);
        return redirect()->route('admin.authors')->with('author_msg', 'Author created.');
    }

    public function update(Request $request, $id)
    {
        $author = Author::findOrFail($id);
        $this->save($request, $author);
        return redirect()->route('admin.authors')->with('author_msg', 'Author updated.');
    }

    // Deleting moves that author's blogs to the default author. The default author cannot be deleted.
    public function delete($id)
    {
        $author = Author::findOrFail($id);
        if ($author->is_default) {
            return redirect()->route('admin.authors')->with('author_err', 'The default author cannot be deleted. Make another author default first.');
        }
        $def = Author::defaultAuthor();
        Blog::where('author_id', $author->id)->update(['author_id' => $def ? $def->id : null]);
        $author->delete();
        return redirect()->route('admin.authors')->with('author_msg', 'Author deleted. Their blogs now show the default author.');
    }
}
