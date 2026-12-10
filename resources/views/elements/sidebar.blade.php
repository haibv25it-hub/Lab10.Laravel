<a class="btn shadow-none d-flex align-items-center justify-content-between bg-primary text-white w-100" data-toggle="collapse" href="#navbar-vertical" style="height: 65px; margin-top: -1px; padding: 0 30px;">
    <h6 class="m-0">Categories</h6>
    <i class="fa fa-angle-down text-dark"></i>
</a>
<nav class="collapse show navbar navbar-vertical navbar-light align-items-start p-0 border border-top-0 border-bottom-0" id="navbar-vertical">
    <div class="navbar-nav w-100 overflow-hidden" style="height: 410px">
        @foreach($category as $key => $cate)
            <a href="{{ url('/danh-muc-san-pham/' . $cate->slug_category_product) }}" class="nav-item nav-link">
                {{ $cate->category_name }}
            </a>
        @endforeach
    </div>
</nav>

<div class="brands_products mt-4"><!--brands_products-->
    <h2>Thương hiệu sản phẩm</h2>
    <div class="brands-name">
        <ul class="nav nav-pills nav-stacked flex-column">
            @foreach($brand as $key => $brand_item)
                <li class="nav-item">
                    <a href="{{ url('/thuong-hieu-san-pham/' . $brand_item->brand_slug) }}" class="nav-item nav-link">
                        <span class="pull-right float-right">(50)</span>{{ $brand_item->brand_name }}
                    </a>
                </li>
            @endforeach
        </ul>
    </div>
</div><!--/brands_products-->