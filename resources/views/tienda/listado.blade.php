@extends('app.master')

     @section('titulo')
    
     @endsection

    @section('style')
      <style type="text/css">
        col {
            flex: 1 0 0%;
          }
                    .mb-5 {
            margin-bottom: 3rem !important;
          }

          .card {
            position: relative;
            display: flex;
            flex-direction: column;
            min-width: 0;
            word-wrap: break-word;
            background-color: #fff;
            background-clip: border-box;
            border: 1px solid rgba(0, 0, 0, 0.125);
            border-radius: 0.25rem;
          }
          .h-100 {
            height: 100% !important;
          }
          .card-img,
          .card-img-top,
          .card-img-bottom {
            width: 100%;
          }

          .card-img,
          .card-img-top {
            border-top-left-radius: calc(0.25rem - 1px);
            border-top-right-radius: calc(0.25rem - 1px);
          }
          .card-group > .card:not(:last-child) .card-img-top,
          .card-group > .card:not(:last-child) .card-header {
              border-top-right-radius: 0;
            }
            .card-group > .card:not(:first-child) .card-img-top,
          .card-group > .card:not(:first-child) .card-header {
              border-top-left-radius: 0;
            }
            .card-body {
            flex: 1 1 auto;
            padding: 1rem 1rem;
          }
          .p-4 {
            padding: 1.5rem !important;
          }
          .fw-bolder {
            font-weight: bolder !important;
          }
          .card > .card-header + .list-group,
          .card > .list-group + .card-footer {
            border-top: 0;
          }

          .card-footer {
            padding: 0.5rem 1rem;
            background-color: rgba(0, 0, 0, 0.03);
            border-top: 1px solid rgba(0, 0, 0, 0.125);
          }
          .card-footer:last-child {
            border-radius: 0 0 calc(0.25rem - 1px) calc(0.25rem - 1px);
          }
          .card-group > .card:not(:last-child) .card-img-bottom,
          .card-group > .card:not(:last-child) .card-footer {
              border-bottom-right-radius: 0;
            }
            .card-group > .card:not(:first-child) {
              border-top-left-radius: 0;
              border-bottom-left-radius: 0;
            }
            .card-group > .card:not(:first-child) .card-img-top,
          .card-group > .card:not(:first-child) .card-header {
              border-top-left-radius: 0;
            }
            .card-group > .card:not(:first-child) .card-img-bottom,
          .card-group > .card:not(:first-child) .card-footer {
              border-bottom-left-radius: 0;
            }
            .pt-0 {
            padding-top: 0 !important;
          }
          .border-top-0 {
            border-top: 0 !important;
          }
          .bg-transparent {
            --bs-bg-opacity: 1;
            background-color: transparent !important;
          }

          .py-5 {
            padding-top: 3rem !important;
            padding-bottom: 3rem !important;
          }

            .container,
            .container-fluid,
            .container-xxl,
            .container-xl,
            .container-lg,
            .container-md,
            .container-sm {
              width: 100%;
              padding-right: var(--bs-gutter-x, 0.75rem);
              padding-left: var(--bs-gutter-x, 0.75rem);
              margin-right: auto;
              margin-left: auto;


            }

            @media (min-width: 576px) {
              .container-sm, .container {
                max-width: 540px;
              }
            }
            @media (min-width: 768px) {
              .container-md, .container-sm, .container {
                max-width: 720px;
              }
            }
            @media (min-width: 992px) {
              .container-lg, .container-md, .container-sm, .container {
                max-width: 960px;
              }
            }
            @media (min-width: 1200px) {
              .container-xl, .container-lg, .container-md, .container-sm, .container {
                max-width: 1140px;
              }
            }
            @media (min-width: 1400px) {
              .container-xxl, .container-xl, .container-lg, .container-md, .container-sm, .container {
                max-width: 1320px;
              }
            }
            .px-lg-5 {
              padding-right: 3rem !important;
              padding-left: 3rem !important;
            }
            .mt-5 {
              margin-top: 3rem !important;
            }
            .row {
            --bs-gutter-x: 1.5rem;
            --bs-gutter-y: 0;
            display: flex;
            flex-wrap: wrap;
            margin-top: calc(-1 * var(--bs-gutter-y));
            margin-right: calc(-0.5 * var(--bs-gutter-x));
            margin-left: calc(-0.5 * var(--bs-gutter-x));
          }
          .row > * {
            flex-shrink: 0;
            width: 100%;
            max-width: 100%;
            padding-right: calc(var(--bs-gutter-x) * 0.5);
            padding-left: calc(var(--bs-gutter-x) * 0.5);
            margin-top: var(--bs-gutter-y);
          }
          .gx-4 {
            --bs-gutter-x: 1.5rem;
          }
          .gx-lg-5 {
            --bs-gutter-x: 3rem;
          }
          .row-cols-2 > * {
            flex: 0 0 auto;
            width: 50%;
          }
          .row-cols-md-3 > * {
              flex: 0 0 auto;
              width: 33.3333333333%;
            }
            .row-cols-xl-4 > * {
              flex: 0 0 auto;
              width: 25%;
            }
          .justify-content-center {
            justify-content: center !important;
          }
          .fw-bolder {
            font-weight: bolder !important;
          }
          .masthead .masthead-avatar {
            width: 60rem;
          }
          .mb-5 {
            margin-bottom: 3rem !important;
          }
          .masthead {
            padding-top: calc(6rem + 74px);
            padding-bottom: 6rem;
          }
          .masthead .masthead-heading {
            font-size: 2.75rem;
            line-height: 2.75rem;
          }
          .masthead .masthead-subheading {
            font-size: 1.25rem;
          }
          .masthead .masthead-avatar {
            width: 60rem;
          }
          .d-flex {
            display: flex !important;
          }
          .align-items-center {
            align-items: center !important;
          }
          .flex-column {
            flex-direction: column !important;
          }
          .bor{
            border-radius: 5px;
            border: 5px solid black;
          }
          .textos{
      text-align: center;
      font-size: 25px;
      font-family: Verdana;
      color: black;}
</style>
@endsection

     @section('contenido')

     
         
 
<section class="py-5" >
            <div  id="app" class="container  px-lg-5 mt-5" >
                <div class="row gx-4 gx-lg-5 row-cols-2 row-cols-md-3 row-cols-xl-4 justify-content-center">
                  
      <div class="col mb-5 "   v-for="elemento in productos">
                        <div class="card h-100 bor ">
                            <!-- Product image-->
                            <img class="card-img-top" :src="'{{URL::to('/')}}/'+elemento.foto" alt="" width="50" /> <br></br>
                            <!-- Product details-->
                            <div class="card-body p-4 text-white text-center">
                                <div class="text-center textos">
                                    <!-- Product name-->
                                    <h5 class="fw-bolder textos"> @{{elemento.nombre}}</h5>

                                    <!-- Product price-->
                                    $ @{{elemento.precio}}
                                </div>
                            </div>
                            <div class="card-footer p-4 pt-0 border-top-0 bg-transparent">
                                <div class="text-center textos"><a  class="btn btn-dark" href="#" method="POST"> COMPRAR</a></div>
                            </div>
                        </div>
                    </div>
                    </div>
            </div>
        </section>
   

  @endsection

  @section('script')
  <script>
   new Vue({
      el:'#app',
      data:{
    
        productos:<?php echo json_encode($productos);?>
              }
      ,methods:{}
  });
  </script>
  @endsection
