@extends('layouts.app')
@section('content')
title>Create Category</title>
    <div class="container">
        <div class="row">
            <div class="col-md-4"></div>
            <div class="col-md-4">
                <form action="{{ route('categories.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="name" class="form-label">Name</label>
                        <input type="text" value="" name="name" class="form-control" id="name"
                            aria-describedby="name">
                    </div>
                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label>
                        <div class="form-floating">
                            <textarea class="form-control" name="description" placeholder="Leave a description here" id="description"
                                style="height: 100px"></textarea>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary">Create</button>
                </form>
            </div>
            <div class="col-md-4"></div>
        </div>
    </div>
@endsection
