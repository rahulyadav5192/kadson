@extends('layouts.frontend')
<?php
if (!isset($meta_tags)) {
    $tag            =   'My Event Store';
    $decsription    =   'My Event Store';
} else {
    $tag            =   $meta_tags->tag;
    $decsription    =   $meta_tags->description;
}
?>
@section('title', $tag)
@section('meta_description', $decsription)
@section('content')
@include('frontend.header')

<!-- Blog Details Area Start -->
<div class="blog-details-area ptb-80">
    <div class="container">
        <div class="row">
            <div class="col-lg-8">
                <div class="blog_left_sidebar">
                    <?php
                    // echo '<prE>';
                    // die(print_r($blogs));
                    foreach ($blogs as $key => $blog_value) {
                        if ($blog_value->slug) {
                            $readmore_url = route('blogs.details', $blog_value->slug);
                        } else {
                            $readmore_url = route('blogs.details', $blog_value->id);
                        }

                    ?>
                 
                        <article class="row blog_item">
                            <div class="col-md-3">
                                <div class="blog_info text-right">
                                    <div class="post_tag">
                                        <a href="" class="active"><?= $blog_value->category_name ?></a>
                                    </div>
                                    <ul class="blog_meta list">
                                        <li><a class="active"><?= date('d M, Y', strtotime($blog_value->blog_date)) ?>&nbsp;<i class="fa fa-calendar" aria-hidden="true"></i></a></li>
                                    </ul>
                                </div>
                            </div>
                            <div class="col-md-9">
                                <div class="blog_post">
                                    <img src="{{asset('uploads/blogs')}}/<?= $blog_value->blog_image ?>" alt="">
                                    <br />
                                    <div class="blog_details">
                                        <a href="{{$readmore_url}}">
                                            <h2><?= $blog_value->blog_name ?></h2>
                                        </a>
                                        <p><?= $blog_value->short_description ?></p>
                                        <a href="{{$readmore_url}}" class="blog_btn">View More</a>
                                    </div>
                                </div>
                            </div>
                        </article>
                        <br />
                    <?php } ?>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="blog_right_sidebar">
                    <aside class="single_sidebar_widget post_category_widget">
                        <h4 class="widget_title">Categories</h4>
                        <ul class="list cat-list"> 
                            <?php foreach ($blogs_categories as $key => $cat_value) {
                               
                                      if (isset($cat_value['slug']) && $cat_value['slug'] != '') {
                                    $blog_category_slug = $cat_value['slug'];
                                } else {
                                    $blog_category_slug = $cat_value['id'];
                                }

                                if ($cat_value['blog_count'] > 0) {
                            ?>
                                    <li>
                                        <a href="{{route('blogs.category',$blog_category_slug)}}" class="d-flex justify-content-between">
                                            <p><?= $cat_value['category_name'] ?></p>
                                            <p><?= $cat_value['blog_count'] ?></p>
                                        </a>
                                    </li>
                            <?php }
                            } ?>
                        </ul>
                        <div class="br"></div>
                    </aside>

                </div>
            </div>
        </div>
    </div>
</div>
<!-- Blog Details Area End -->

@include('frontend.footer')
@endsection
