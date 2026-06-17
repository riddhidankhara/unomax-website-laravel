@extends('admin.layouts.master')
<style>
    .searchBar{
        margin-right:22px !important;
    }
</style>
@section('content')
    <div class="container-fluid">
        <div class="row">
                     <div class="col-md-12">
                <div class="card">
                 <div class="header" style="background: #e2d1d1">
                                        <h2>
                                            Product images upload
                                        </h2>
                                    </div>
                     <br>
                     <a href="{{ url('/admin/productimages/create') }}" class="btn btn-success btn-sm waves-effect" title="Add New Productimage" style="margin-left: 22px;">
                        <i class="material-icons">add_circle</i> Add New
                     </a>
                     {!! Form::open(['method' => 'GET', 'url' => '/admin/productimages', 'class' => 'navbar-form navbar-right searchBar', 'role' => 'search'])  !!}
                             <div class="input-group">
                             <input type="text" class="form-control" name="search" placeholder="Search..." style="border: ridge">
                             <span class="input-group-btn">
                             <button class="" type="submit">
                             <i class="material-icons" style="height: 27px !important;">search</i>
                              </button>
                              </span>
                              </div>
                     {!! Form::close() !!}
                     <div class="body">
                     <br>
                      <div class="table-responsive">
                        <table class="table table-bordered table-striped table-hover">
                                <thead>
                                    <tr>
                                        <th>Sr.No</th>
                                        <th>Product Name</th>
                                        <th>Color Name</th>
                                        <th>Product Color Image</th>
                                        <th>Image Caption</th>
                                        <th>Status</th>
                                        @can('view_productimages','edit_productimages', 'delete_productimages')
                                        <th class="text-center">Actions</th>
                                        @endcan
                                    </tr>
                                </thead>
                                <tbody>
                                @foreach($productimages as $key => $item)
                                    <tr>
                                        <td>{{ ++$key }}</td>
                                        <td>{{ $item->product_name }}</td>
                                        <td>{{ $item->color_name }}</td>
                                        <td ><img style="width: 50px" src="{{ asset($item->product_color_image)}}"></td>
                                        <td>{{ $item->caption }}</td>
                                        <td>{{ $item->status==1?'Active':'Disabled' }}</td>
                                        @can('view_productimages')
                                        <td class="text-center">
                                        <a href="{{ url('/admin/productimages/' . $item->id) }}" title="View Productimage"><button class="btn btn-info btn-xs"><i class="material-icons">remove_red_eye</i> View</button></a>
                                        @include('shared._actions', ['entity' => 'productimages',
                                        'id' => $item->id
                                        ])
                                         </td>
                                        @endcan
                                      </tr>
                                @endforeach
                                </tbody>
                            </table>
                            <div class="pagination-wrapper"> {!! $productimages->appends(['search' => Request::get('search')])->render() !!} </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
