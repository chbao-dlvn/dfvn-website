@extends('layouts.app_dfvn_new')
@section('styles')
<link rel="stylesheet" media="all" href="/dfvn/core/themes/stable/css/system/components/hidden.module.css" />
<link rel="stylesheet" media="all" href="/dfvn/modules/ds/css/ds-2col.css" />
<link rel="stylesheet" media="all" href="/dfvn/themes/dfvn/css/dfvn-whoweare/careers.css" />
<style type="text/css">
    
</style>
@endsection
@section('js')

@endsection
@section('content')
<div id="main-wrapper" class="layout-main-wrapper layout-container clearfix">
   <div id="main" class="layout-main clearfix">
      <div>
         <div id="block-breadcrumbs" class="settings-tray-editable block block-system block-system-breadcrumb-block" data-drupal-settingstray="editable">
            <nav class="breadcrumb" role="navigation" aria-labelledby="system-breadcrumb">
               <h2 id="system-breadcrumb" class="visually-hidden">Breadcrumb</h2>
               <ol class="breadcrumb">
                 <li class="breadcrumb-item">
                     <a href="{{$lang}}">{{ __('personal-development.breadcrumb_home') }}</a>
                  </li>
                  <li class="breadcrumb-item">
                     <a href="{{$lang}}/who-we-are/careers">{{ __('personal-development.breadcrumb_careers') }} </a>
                  </li>
               </ol>
            </nav>
         </div>
      </div>
      <main id="content" class="column main-content" role="main">
         <section class="section">
            <a id="main-content" tabindex="-1"></a>
            <div>
               <div data-drupal-messages-fallback="" class="hidden"></div>
               <div id="block-dfvn-content" class="block block-system block-system-main-block container-custom">
                  <div class="content">
                     <div data-history-node-id="24" class="node node--type-careers-why-working-dfvn node--view-mode-full ds-2col clearfix item">
                        <div class="group-left">
                           <div>  <img src="/dfvn/sites/default/files/2019-08/careers-01.jpg" width="936" height="667" alt="Personal Development" typeof="foaf:Image">
                           </div>
                        </div>
                         <div class="group-right">
                           <div>
                              <h2>
                                 {{ __('personal-development.teamwork_title') }}
                              </h2>
                           </div>
                           <div>
                              <p><span>{{ __('personal-development.teamwork_content') }}</span></p>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
         </section>
      </main>
   </div>
</div>
@endsection
