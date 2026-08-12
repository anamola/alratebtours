@extends('layouts.admin')

@section('content')

    <div class="app-content content">
        <div class="content-wrapper">
            <div class="content-header row">
                <div class="content-header-left col-md-6 col-12 mb-2">
                    <div class="row breadcrumbs-top">
                        <div class="breadcrumb-wrapper col-12">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="">الرئيسية </a>
                                </li>
                                <li class="breadcrumb-item"><a href="{{route('products.index')}}"> كل المنتجات  </a>
                                </li>
                                <li class="breadcrumb-item active"> <a href="">تعديل منتج</a>
                                </li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>
            <div class="content-body">
                <!-- Basic form layout section start -->
                <section id="basic-form-layouts">
                    <div class="row match-height">
                        <div class="col-md-12">
                            <div class="card">
                                <div class="card-header">
                                    <h4 class="card-title" id="basic-layout-form"> تعديل  المنتج  </h4>
                                    <a class="heading-elements-toggle"><i
                                            class="la la-ellipsis-v font-medium-3"></i></a>
                                    <div class="heading-elements">
                                        <ul class="list-inline mb-0">
                                            <li><a data-action="collapse"><i class="ft-minus"></i></a></li>
                                            <li><a data-action="reload"><i class="ft-rotate-cw"></i></a></li>
                                            <li><a data-action="expand"><i class="ft-maximize"></i></a></li>
                                            <li><a data-action="close"><i class="ft-x"></i></a></li>
                                        </ul>
                                    </div>
                                </div>
                                @include('admin.includes.alerts.success')
                                @include('admin.includes.alerts.errors')
                                <div class="card-content collapse show">
                                    <div class="card-body">
                                        <form class="form"
                                              action="{{route('products.update',$product->id)}}"
                                              method="POST"
                                              enctype="multipart/form-data">
                                            @csrf
                                            @method('PUT')
                                            <input name="id" value="{{$product->id}}" type="hidden">


                                            <div class="row">
                                                <div class="col-lg-6">
                                                    <div class="form-group">
                                                        <label> صورة المنتج </label>
                                                        <label id="photo" class="file center-block">
                                                            <input type="file" id="file" name="photo">
                                                            <span class="file-custom"></span>
                                                        </label>
                                                        @error('photo')
                                                        <span class="text-danger">{{$message}}</span>
                                                        @enderror
                                                    </div>
                                                    <div class="text-center mb-1">
                                                        <img src="{{$product->ImagePath}}" class="rounded-circle  height-150" alt="صورة   ">
                                                    </div>
                                                </div>

                                                <div class="col-lg-6">
                                                    <div class="form-group">
                                                        <label> صورة العرض </label>
                                                        <label id="photo_description" class="file center-block">
                                                            <input type="file" id="file" name="photo_description">
                                                            <span class="file-custom"></span>
                                                        </label>
                                                        @error('photo_description')
                                                        <span class="text-danger">{{$message}}</span>
                                                        @enderror
                                                    </div>
                                                    <div class="text-center mb-1">
                                                        <img
                                                                src="{{$product->ImageDescriptionPath}}"
                                                                class="rounded-circle  height-150" alt="صورة   ">
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="form-group">
                                                <label> القسم </label>
                                                <label id="photo_description" class="file center-block">
                                                    <select type="file" id="file" name="services_id">
                                                        <option value="" selected disabled hidden>اختار القسم</option>
                                                        @foreach($services as $service)
                                                            <option value="{{$service->id}}" {{ $product->services_id == $service->id ? 'selected' : '' }}>{{$service->title_ar}}</option>
                                                        @endforeach
                                                    </select>
                                                    <span class="file-custom"></span>
                                                </label>
                                                @error('services_id')
                                                <span class="text-danger">{{$message}}</span>
                                                @enderror
                                            </div>
                                            <div class="form-body">

                                                <h4 class="form-section"><i class="ft-home"></i>بيانات المنتجات </h4>


                                                <div class="row">


                                                    <div class="col-lg-6">
                                                        <div class="form-group">
                                                            <label for="projectinput1"> اسم المنتج
                                                                - {{__('messages.ar')}} </label>
                                                            <input type="text" value="{{$product->title_ar}}" id="name"
                                                                   class="form-control"
                                                                   placeholder="  "
                                                                   name="title_ar">
                                                            @error("title_ar")
                                                            <span class="text-danger"> هذا الحقل مطلوب</span>
                                                            @enderror
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-6">
                                                        <div class="form-group">
                                                            <label for="projectinput1"> اسم المنتج
                                                                - {{__('messages.en')}} </label>

                                                            <input type="text" value="{{$product->title_en}}" id="name"
                                                                   class="form-control"
                                                                   placeholder="  "
                                                                   name="title_en">
                                                            @error("title_en")
                                                            <span class="text-danger"> هذا الحقل مطلوب</span>
                                                            @enderror
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-6">
                                                        <div class="form-group">
                                                            <label for="description_ar"> وصف المنتج
                                                                - {{__('messages.ar')}} </label>

                                                            <textarea id="froala-editor"
                                                                      class="form-control"
                                                                      placeholder="  "
                                                                      name="description_ar">{{$product->description_ar}} </textarea>
                                                            @error("description_ar")
                                                            <span class="text-danger"> هذا الحقل مطلوب</span>
                                                            @enderror
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-6">
                                                        <div class="form-group">
                                                            <label for="description_en"> وصف المنتج
                                                                - {{__('messages.en')}} </label>
                                                            <textarea id="froala-editor"
                                                                      class="form-control"
                                                                      placeholder="  "
                                                                      name="description_en"> {{$product->description_en}}</textarea>
                                                            @error("description_en")
                                                            <span class="text-danger"> هذا الحقل مطلوب</span>
                                                            @enderror
                                                        </div>
                                                    </div>

                                                    <div class="col-lg-6">
                                                        <div class="form-group">
                                                            <label for="price_before_discount"> سعر المنتج قبل الخصم</label>
                                                            <input type="text" value="{{$product->price_before_discount}}" id="price_before_discount"
                                                                   class="form-control"
                                                                   placeholder="  "
                                                                   name="price_before_discount">
                                                            @error("price_before_discount")
                                                            <span class="text-danger"> هذا الحقل مطلوب</span>
                                                            @enderror
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-6">
                                                        <div class="form-group">
                                                            <label for="price_after_discount"> سعر المنتج بعد الخصم</label>

                                                            <input type="text" value="{{$product->price_after_discount}}" id="price_after_discount"
                                                                   class="form-control"
                                                                   placeholder="  "
                                                                   name="price_after_discount">
                                                            @error("price_after_discount")
                                                            <span class="text-danger"> هذا الحقل مطلوب</span>
                                                            @enderror
                                                        </div>
                                                    </div>

                                                </div>


                                            </div>



                                            <div class="form-actions">
                                                <button type="button" class="btn btn-warning mr-1"
                                                        onclick="history.back();">
                                                    <i class="ft-x"></i> تراجع
                                                </button>
                                                <button type="submit" class="btn btn-primary">
                                                    <i class="la la-check-square-o"></i> حفظ
                                                </button>
                                            </div>
                                        </form>




                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
                <!-- // Basic form layout section end -->
            </div>
        </div>
    </div>

@endsection
