
@extends('admin.layouts.app')
@section('title', 'All Multiple Images')
@section('content')

<div class="page-content">
    <div class="container-fluid">
        <div class="container">

            <div class="card">

                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4>Multi Image List</h4>

                    <a href="{{ route('admin.multi_image.create') }}"
                       class="btn btn-primary btn-sm">
                        <i class="fas fa-plus"></i> Add Multi Image
                    </a>
                </div>

                <div class="card-body">

                    {{-- Success Message --}}
                    @if(session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif

                    <div class="table-responsive">

                        <table id="datatable"
                            class="table table-bordered table-striped dt-responsive nowrap"
                            style="border-collapse: collapse; border-spacing: 0; width: 100%;">

                            <thead>
                                <tr>
                                    <th style="width: 60px;">SL</th>
                                    <th>Image</th>
                                    <th>Image Path</th>
                                    <th style="width: 150px;">Action</th>
                                </tr>
                            </thead>

                            <tbody>

                                @foreach($images as $image)

                                    <tr>
                                        <td>{{ $loop->iteration }}</td>

                                        <td>
                                            <img src="{{ asset('storage/'.$image->photo_gallery) }}"
                                                 width="100"
                                                 height="70"
                                                 style="object-fit: cover; border-radius: 5px;">
                                        </td>

                                        <td>
                                            {{ $image->photo_gallery }}
                                        </td>

                                        <td>

                                            {{-- Edit Button --}}
                                            <a href="{{ route('admin.multi_image.edit', $image->id) }}"
                                               class="btn btn-sm btn-primary">
                                                <i class="fas fa-edit"></i> Edit
                                            </a>

                                            {{-- Delete Button --}}
                                            <form action="{{ route('admin.multi_image.delete', $image->id) }}"
                                                  method="POST"
                                                  style="display: inline-block;">

                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                    class="btn btn-sm btn-danger"
                                                    onclick="return confirm('Are you sure you want to delete this image?')">

                                                    <i class="fas fa-trash"></i> Delete

                                                </button>

                                            </form>

                                        </td>
                                    </tr>

                                @endforeach

                            </tbody>

                        </table>

                    </div>

                </div>
            </div>

        </div>
    </div>
</div>

@endsection
