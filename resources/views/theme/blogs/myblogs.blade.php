@extends('theme.master')

@section('title', 'My Blogs')
@section('content')

    @include('theme.partials.hero', ['title' => 'My Blogs'])

    <!-- ================ contact section start ================= -->
    <section class="section-margin--small section-margin">
        <div class="container">
            <div class="row">
                <div class="col-12">

                    @if (session('BlogDeletestatus'))
                        <div class="alert alert-success">
                            {{ session('BlogDeletestatus') }}
                        </div>
                    @endif

                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Title</th>
                                    <th>Description</th>
                                    <th>Category</th>
                                    <th>Image</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if(count($blogs) > 0)
                                    @foreach ($blogs as $blog)
                                        <tr>
                                            <td>{{ $blog->name }}</td>
                                            <td>{{ Str::limit($blog->description, 50) }}</td>
                                            <td>{{ $blog->category->name }}</td>
                                            <td>
                                                @if ($blog->image)
                                                    <img src="{{ asset('storage/blogs/' . $blog->image) }}" alt="{{ $blog->name }}" width="100">
                                                @else
                                                    No Image
                                                @endif
                                            </td>
                                            <td>
                                                <a target="_blank" href="{{ route('blogs.show', $blog) }}" class="btn btn-primary btn-sm">View</a>
                                                <a href="{{ route('blogs.edit', $blog) }}" class="btn btn-warning btn-sm">Edit</a>

                                                <form action="{{ route('blogs.destroy', $blog) }}" method="POST" style="display:inline;"
                                                id="delete_form">
                                                    @method('DELETE')
                                                    @csrf
                                                    {{-- <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this blog?');">Delete</button> --}}
                                                <a href="javascript:$('form#delete_form').submit();" class="btn btn-danger btn-sm">Delete</a>
                                                </form>


                                            </td>
                                        </tr>
                                    @endforeach
                                @endif
                            </tbody>
                        </table>
                                @if(count($blogs) > 0)
                                    {{-- {{ $blogs->links() }} --}}
                                    {{ $blogs->render('pagination::bootstrap-4') }}
                                @endif
                </div>
            </div>
        </div>
    </section>
    <!-- ================ contact section end ================= -->

@endsection
