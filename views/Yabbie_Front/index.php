<?php

//echo "<pre>";
//print_r($services);
//die();

?>


<div id="main" class="sidebar-none sidebar-divider-off">

    <div class="main-gradient"></div>
    <div class="wf-wrap">
        <div class="wf-container-main">

            <div id="content" class="content" role="main">

                <style>
                    .iframe-for{
                        float: right; 
                        width: 50%;
                    }
                    
                    .main_section_site{
                        /*background-image: url(https://yabbie.co.uk/public/site_assets/wp-content/uploads/2021/06/Business-feature.jpg);*/
                        background-image: url(https://yabbie.co.uk/public/site_assets/wp-content/uploads/2021/06/Business-feature.png);
                        height: 600px;
                        background-repeat: no-repeat;
                        background-size: 100%;
                        z-index: 10;
                    }
                    
                </style>



                
                <section class="main_section_site">
                    
                    <div class="iframe-for">

                        <div style="background: rgba(245, 245, 245, 0.8); padding: 0px; width: 450px; max-width: 100%; margin: 40px auto 0 auto; border-radius: 2px; box-shadow: 0px 0px 5px #cbcbcb; border: 1px #ffffff solid;">
                            <!--<h4 style="text-align: center; padding-top: 5px;">Book A Ride Now</h4>-->
                            <h4 style="padding-top: 10px; padding-left: 20px; font-weight: 300;">Price Match Booking</h4>
                            
                            <div class="mini-widgets" style="padding-top: 11px; padding-bottom: 20px; text-align: center;">                            
                                
                                <a href="<?php echo base_url('price-match-booking'); ?>" class="microwidget-btn mini-button header-elements-button-1 show-on-desktop hide-on-first-switch hide-on-second-switch microwidget-btn-bg-on microwidget-btn-hover-bg-on disable-animation-bg border-on hover-border-on btn-icon-align-right" >
                                    <span>Click here for Price Match Booking</span>
                                </a>
                                
                                <div style="text-align: center; margin-left: 12%">
                                    <a style="width: 275px" href="<?php echo base_url('price-match-booking'); ?>" class="hide-on-desktop-1 microwidget-btn mini-button header-elements-button-1 microwidget-btn-bg-on microwidget-btn-hover-bg-on disable-animation-bg border-on hover-border-on btn-icon-align-right" >
                                        <span>Click here for Price Match Booking</span>
                                    </a>
                                </div>
                                
                            </div>

                        </div>

                        <!--no longer available on internet since showing server IP error that why i comment the below code-->
                        <!--<iframe onload="frameload()" style="height: 500px;" src="https://app.yabbie.co.uk/booking/widget?site_key=522c28d465fdeb0cc48f63681fe1d562" id="eto-iframe-booking-widget" allow="geolocation" scrolling="yes" width="100%" frameborder="0"></iframe>                -->

                    
                    <!--<script>iFrameResize({log:false, targetOrigin:'*', checkOrigin:false}, "iframe#eto-iframe-booking-widget");</script>-->
                    <script>
//                        function frameload(){
//                             $(".etoStep1HeaderMini").hide();
//                        }
                  </script>
                    
                </section>                    
                
            </div><!-- #content -->

            
            
            
            <section style="background-color: #fbfbfd; z-index: 9" class="elementor-section elementor-top-section elementor-element elementor-element-f60bed5 elementor-section-boxed elementor-section-height-default elementor-section-height-default" data-id="f60bed5" data-element_type="section">
                <div class="elementor-container elementor-column-gap-default">
                    <div class="elementor-row">
                        <div class="elementor-column elementor-col-100 elementor-top-column elementor-element elementor-element-f961bb1" data-id="f961bb1" data-element_type="column">
                            <div class="elementor-column-wrap elementor-element-populated">
                                <div class="elementor-widget-wrap">
                                    
                                    <div class="elementor-element elementor-element-2b0e840 elementor-widget elementor-widget-heading" data-id="2b0e840" data-element_type="widget" data-widget_type="heading.default">
                                        <div class="elementor-widget-container">
                                            <h3 class="elementor-heading-title elementor-size-default" style="font-size: 44px; text-align: center; padding-top: 41px; color: black;">Our services</h3>		
                                        </div>
                                    </div>
                                    
                                    <div class="elementor-element elementor-element-e55b553 elementor-widget elementor-widget-spacer" data-id="e55b553" data-element_type="widget" data-widget_type="spacer.default">
                                        <div class="elementor-widget-container">
                                            <div class="elementor-spacer">
                                                <div class="elementor-spacer-inner"></div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            
            <section style="background-color: #fbfbfd; padding-bottom: 40px;" class="elementor-section elementor-top-section elementor-element elementor-element-d01b12b elementor-section-boxed elementor-section-height-default elementor-section-height-default" data-id="d01b12b" data-element_type="section">
                <div class="elementor-container elementor-column-gap-default">
                    <div class="elementor-row">
                        <div class="elementor-column elementor-col-33 elementor-top-column elementor-element elementor-element-5bb481e" data-id="5bb481e" data-element_type="column">
                            <div class="elementor-column-wrap elementor-element-populated">
                                <div class="elementor-widget-wrap">
                                    <div class="elementor-element elementor-element-a89d6b8 elementor-widget elementor-widget-image" data-id="a89d6b8" data-element_type="widget" data-widget_type="image.default">
                                        <div class="elementor-widget-container">
                                            <div class="elementor-image">
                                                <a href="https://yabbie.co.uk/airport-transfers">
                                                    <img style="height: 240px; width: 384px" class="attachment-full size-full jetpack-lazy-image jetpack-lazy-image--handled entered lazyloaded" src="<?php echo !empty($services[0]->service_name) ? base_url('uploads/services_images/') . $services[0]->service_image : 'https://images.ctfassets.net/ov8o7v78mnye/7tbsRr8S3bPurhnVMu8c5Z/2dc6145133298aede80c00bde99ca793/Intercity_rides_.jpg' ?>">
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="elementor-element elementor-element-04a8700 elementor-widget elementor-widget-heading" data-id="04a8700" data-element_type="widget" data-widget_type="heading.default">
                                        <div class="elementor-widget-container">
                                            <h3 class="elementor-heading-title elementor-size-default" style="color: black"><?php echo $services[0]->service_banner_title ?></h3>
                                        </div>
                                    </div>
                                    
                                    <div class="elementor-element elementor-element-036beaa elementor-widget elementor-widget-text-editor" data-id="036beaa" data-element_type="widget" data-widget_type="text-editor.default">
                                        <div class="elementor-widget-container">
                                            <div class="elementor-text-editor elementor-clearfix">
                                                <p><?php echo $services[0]->service_short_desc ?></p>					
                                            </div>
                                        </div>
                                    </div>
                                    <div data-dce-background-color="#FF8500" class="elementor-element elementor-element-d0b2f96 elementor-align-left elementor-widget elementor-widget-button" data-id="d0b2f96" data-element_type="widget" data-widget_type="button.default">
                                        <div class="elementor-widget-container">
                                            <div class="elementor-button-wrapper">
                                                <a style="background-color: #f58200;" href="https://yabbie.co.uk/airport-transfers" class="elementor-button-link elementor-button elementor-size-md" role="button">
                                                    <span class="elementor-button-content-wrapper">
                                                        <span class="elementor-button-text">Find out more</span>
                                                    </span>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="elementor-column elementor-col-33 elementor-top-column elementor-element elementor-element-6e819f4" data-id="6e819f4" data-element_type="column">
                            <div class="elementor-column-wrap elementor-element-populated">
                                <div class="elementor-widget-wrap">
                                    <div class="elementor-element elementor-element-d119c5a elementor-widget elementor-widget-image" data-id="d119c5a" data-element_type="widget" data-widget_type="image.default">
                                        <div class="elementor-widget-container">
                                            <div class="elementor-image">
                                                <a href="https://yabbie.co.uk/hail-a-chauffeur">
                                                    <img style="height: 240px; width: 384px" class="attachment-full size-full jetpack-lazy-image jetpack-lazy-image--handled entered lazyloaded" src="<?php echo !empty($services[1]->service_name) ? base_url('uploads/services_images/') . $services[1]->service_image : 'https://images.ctfassets.net/ov8o7v78mnye/7tbsRr8S3bPurhnVMu8c5Z/2dc6145133298aede80c00bde99ca793/Intercity_rides_.jpg' ?>">
                                                </a>                                                    
                                            </div>
                                        </div>
                                    </div>
                                    <div class="elementor-element elementor-element-c3a338f elementor-widget elementor-widget-heading" data-id="c3a338f" data-element_type="widget" data-widget_type="heading.default">
                                        <div class="elementor-widget-container">
                                            <h3 class="elementor-heading-title elementor-size-default" style="color: black"><?php echo $services[1]->service_banner_title ?></h3>		</div>
                                    </div>
                                    <div class="elementor-element elementor-element-a62c336 elementor-widget elementor-widget-text-editor" data-id="a62c336" data-element_type="widget" data-widget_type="text-editor.default">
                                        <div class="elementor-widget-container">
                                            <div class="elementor-text-editor elementor-clearfix">
                                                <p><?php echo $services[1]->service_short_desc ?></p>					
                                            </div>
                                        </div>
                                    </div>
                                    <div data-dce-background-color="#FF8500" class="elementor-element elementor-element-aab1af5 elementor-align-left elementor-widget elementor-widget-button" data-id="aab1af5" data-element_type="widget" data-widget_type="button.default">
                                        <div class="elementor-widget-container">
                                            <div class="elementor-button-wrapper">
                                                <a style="background-color: #f58200;" href="https://yabbie.co.uk/hail-a-chauffeur" class="elementor-button-link elementor-button elementor-size-md" role="button">
                                                    <span class="elementor-button-content-wrapper">
                                                        <span class="elementor-button-text">Find out more</span>
                                                    </span>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="elementor-column elementor-col-33 elementor-top-column elementor-element elementor-element-3eb8b96" data-id="3eb8b96" data-element_type="column">
                            <div class="elementor-column-wrap elementor-element-populated">
                                <div class="elementor-widget-wrap">
                                    <div class="elementor-element elementor-element-41ec93e elementor-widget elementor-widget-image" data-id="41ec93e" data-element_type="widget" data-widget_type="image.default">
                                        <div class="elementor-widget-container">
                                            <div class="elementor-image">
                                                <a href="https://yabbie.co.uk/work-with-us">
                                                    <img style="height: 240px; width: 384px" class="attachment-full size-full jetpack-lazy-image jetpack-lazy-image--handled entered lazyloaded" src="<?php echo !empty($services[2]->service_name) ?  base_url('uploads/services_images/') . $services[2]->service_image : 'https://images.ctfassets.net/ov8o7v78mnye/7tbsRr8S3bPurhnVMu8c5Z/2dc6145133298aede80c00bde99ca793/Intercity_rides_.jpg' ?>">
                                                </a>                                                    
                                            </div>
                                        </div>
                                    </div>
                                    <div class="elementor-element elementor-element-58cfb44 elementor-widget elementor-widget-heading" data-id="58cfb44" data-element_type="widget" data-widget_type="heading.default">
                                        <div class="elementor-widget-container">
                                            <h3 class="elementor-heading-title elementor-size-default" style="color: black"><?php echo $services[2]->service_banner_title ?></h3>		</div>
                                    </div>
                                    <div class="elementor-element elementor-element-48c71a1 elementor-widget elementor-widget-text-editor" data-id="48c71a1" data-element_type="widget" data-widget_type="text-editor.default">
                                        <div class="elementor-widget-container">
                                            <div class="elementor-text-editor elementor-clearfix">
                                                <p><?php echo $services[2]->service_short_desc ?></p>					</div>
                                        </div>
                                    </div>
                                    <div data-dce-background-color="#FF8500" class="elementor-element elementor-element-59b6c8f elementor-align-left elementor-widget elementor-widget-button" data-id="59b6c8f" data-element_type="widget" data-widget_type="button.default">
                                        <div class="elementor-widget-container">
                                            <div class="elementor-button-wrapper">
                                                <a style="background-color: #f58200;" href="https://yabbie.co.uk/work-with-us" class="elementor-button-link elementor-button elementor-size-md" role="button">
                                                    <span class="elementor-button-content-wrapper">
                                                        <span class="elementor-button-text">Find out more</span>
                                                    </span>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                    </div>
                </div>
            </section>

            
            <section data-dce-background-color="#FFFFFF" class="elementor-section elementor-top-section elementor-element elementor-element-8815cde elementor-section-boxed elementor-section-height-default elementor-section-height-default" data-id="8815cde" data-element_type="section" data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">
                <div class="elementor-container elementor-column-gap-default">
                    <div class="elementor-row">
                        <div class="elementor-column elementor-col-50 elementor-top-column elementor-element elementor-element-26441cd" data-id="26441cd" data-element_type="column">
                            <div class="elementor-column-wrap elementor-element-populated">
                                <div class="elementor-widget-wrap">
                                    <div class="elementor-element elementor-element-17f94f7 elementor-widget elementor-widget-spacer" data-id="17f94f7" data-element_type="widget" data-widget_type="spacer.default">
                                        <div class="elementor-widget-container">
                                            <div class="elementor-spacer">
                                                <div class="elementor-spacer-inner"></div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="elementor-element elementor-element-16b25dc elementor-widget elementor-widget-image" data-id="16b25dc" data-element_type="widget" data-widget_type="image.default">
                                        <div class="elementor-widget-container">
                                            <div class="elementor-image">
                                                <!--<img width="300" height="548" src="<?php // echo base_url('uploads/other_images/Delivery_phone3.webp'); ?>" class="attachment-medium_large size-medium_large jetpack-lazy-image entered jetpack-lazy-image--handled lazyloaded" alt="" data-recalc-dims="1" data-ll-status="loaded" sizes="(max-width: 300px) 100vw, 300px" data-lazy-loaded="1" loading="eager">-->														
                                                <img width="300" height="548" src="<?php echo base_url('uploads/other_images/phone_image.png'); ?>" class="attachment-medium_large size-medium_large jetpack-lazy-image entered jetpack-lazy-image--handled lazyloaded" alt="" data-recalc-dims="1" data-ll-status="loaded" sizes="(max-width: 300px) 100vw, 300px" data-lazy-loaded="1" loading="eager">														
                                            </div>
                                        </div>
                                    </div>
                                    <div class="elementor-element elementor-element-5c42a0c elementor-widget elementor-widget-spacer" data-id="5c42a0c" data-element_type="widget" data-widget_type="spacer.default">
                                        <div class="elementor-widget-container">
                                            <div class="elementor-spacer">
                                                <div class="elementor-spacer-inner"></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="elementor-column elementor-col-50 elementor-top-column elementor-element elementor-element-a4e83fa" data-id="a4e83fa" data-element_type="column">
                            <div class="elementor-column-wrap elementor-element-populated">
                                <div class="elementor-widget-wrap">
                                    <div class="elementor-element elementor-element-4dd0776 elementor-widget elementor-widget-spacer" data-id="4dd0776" data-element_type="widget" data-widget_type="spacer.default">
                                        <div class="elementor-widget-container">
                                            <div class="elementor-spacer">
                                                <div class="elementor-spacer-inner"></div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="elementor-element elementor-element-ad75e88 elementor-widget elementor-widget-heading" data-id="ad75e88" data-element_type="widget" data-widget_type="heading.default">
                                        <div class="elementor-widget-container">
                                            <h2 class="elementor-heading-title elementor-size-default" style="color: black;">Booking via the app?</h2>
                                        </div>
                                    </div>
                                    
                                    <div class="elementor-element elementor-element-8479c63 elementor-align-left elementor-icon-list--layout-traditional elementor-list-item-link-full_width elementor-widget elementor-widget-icon-list" data-id="8479c63" data-element_type="widget" data-widget_type="icon-list.default">
                                        
<!--                                        <div class="elementor-widget-container">
                                            <ul class="elementor-icon-list-items">
                                                
                                                <li class="elementor-icon-list-item">
                                                    <span class="elementor-icon-list-icon">
                                                        <i aria-hidden="true" class=" icomoon-the7-font-the7-arrow-37"></i>						
                                                    </span>
                                                    <span class="elementor-icon-list-text">Enter your pickup and delivery addresses</span>
                                                </li>
                                                
                                                <li class="elementor-icon-list-item" style="margin-top: 5px;">
                                                    <span class="elementor-icon-list-icon">
                                                        <i aria-hidden="true" class=" icomoon-the7-font-the7-arrow-37"></i>						
                                                    </span>
                                                    <span class="elementor-icon-list-text">Enter your pickup and delivery addresses</span>
                                                </li>
                                                
                                                <li class="elementor-icon-list-item" style="margin-top: 5px;">
                                                    <span class="elementor-icon-list-icon">
                                                        <i aria-hidden="true" class=" icomoon-the7-font-the7-arrow-37"></i>						
                                                    </span>
                                                    <span class="elementor-icon-list-text">Enter your pickup and delivery addresses</span>
                                                </li>
                                                
                                                <li class="elementor-icon-list-item" style="margin-top: 5px;">
                                                    <span class="elementor-icon-list-icon">
                                                        <i aria-hidden="true" class=" icomoon-the7-font-the7-arrow-37"></i>						
                                                    </span>
                                                    <span class="elementor-icon-list-text">Enter your pickup and delivery addresses</span>
                                                </li>
                                                

                                            </ul>
                                        </div>                                        -->
                                        
                                        
                                        
                                    </div>
                                    
                                    <div class="elementor-element elementor-element-4e4adb2 elementor-widget elementor-widget-text-editor" data-id="4e4adb2" data-element_type="widget" data-widget_type="text-editor.default">
                                        <div class="elementor-widget-container">
                                            <div class="elementor-text-editor elementor-clearfix">
                                                <p>Download the top rated Yabbie app here</p>					
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <section class="elementor-section elementor-inner-section elementor-element elementor-element-c117774 elementor-section-boxed elementor-section-height-default elementor-section-height-default" data-id="c117774" data-element_type="section">
                                        <div class="elementor-container elementor-column-gap-default">
                                            <div class="elementor-row">
<!--                                                <div class="elementor-column elementor-col-33 elementor-inner-column elementor-element elementor-element-4af5b65" data-id="4af5b65" data-element_type="column">
                                                    <div class="elementor-column-wrap elementor-element-populated">
                                                        <div class="elementor-widget-wrap">
                                                            <div class="elementor-element elementor-element-10e3cf3 elementor-widget elementor-widget-image" data-id="10e3cf3" data-element_type="widget" data-widget_type="image.default">
                                                                <div class="elementor-widget-container">
                                                                    <div class="elementor-image">
                                                                        <a href="https://apps.apple.com/us/app/eto-passenger/id1376499600" target="_blank">
                                                                            <img style="width: 130px " src="<?php echo base_url('uploads/other_images/app_store_icon.svg'); ?>" class="attachment-large size-large jetpack-lazy-image entered lazyloaded jetpack-lazy-image--handled" alt="" data-recalc-dims="1" data-ll-status="loaded" data-lazy-loaded="1" loading="eager"></a>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>-->
                                                <p>
                            <a href="https://apps.apple.com/us/app/yabbie/id6443449357">
                                <img class="alignnone size-full wp-image-18 jetpack-lazy-image" src="<?php echo base_url('uploads/other_images/app_store_icon.svg'); ?>" alt width="123" height="41" >
                            </a> 
                            
                            <a href="https://play.google.com/store/apps/details?id=uk.co.yabbie.customer">
                                <img class="alignnone size-full wp-image-19 jetpack-lazy-image" src="<?php echo base_url('uploads/other_images/google_play_icon_1.png'); ?>" alt width="137" height="41" >
                            </a>
                        </p>
<!--                                                <div class="elementor-column elementor-col-33 elementor-inner-column elementor-element elementor-element-57c4681" data-id="57c4681" data-element_type="column">
                                                    <div class="elementor-column-wrap elementor-element-populated">
                                                        <div class="elementor-widget-wrap">
                                                            <div class="elementor-element elementor-element-3ce014f elementor-widget elementor-widget-image" data-id="3ce014f" data-element_type="widget" data-widget_type="image.default">
                                                                <div class="elementor-widget-container">
                                                                    <div class="elementor-image">
                                                                        <a href="https://play.google.com/store/apps/details?id=com.easytaxioffice.passenger" target="_blank">
                                                                        <img width="137" height="41" src="<?php echo base_url('uploads/other_images/google_play_icon_1.png'); ?>" class="attachment-large size-large jetpack-lazy-image entered lazyloaded jetpack-lazy-image--handled" alt="" data-recalc-dims="1" data-ll-status="loaded" data-lazy-loaded="1" loading="eager"></a>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>-->
                                                
                                                <div class="elementor-column elementor-col-33 elementor-inner-column elementor-element elementor-element-af987b8" data-id="af987b8" data-element_type="column">
                                                    <div class="elementor-column-wrap">
                                                        <div class="elementor-widget-wrap">
                                                        </div>
                                                    </div>
                                                </div>
                                                
                                            </div>
                                        </div>
                                    </section>
                                    
                                    <div class="elementor-element elementor-element-eb64f3d elementor-widget elementor-widget-spacer" data-id="eb64f3d" data-element_type="widget" data-widget_type="spacer.default">
                                        <div class="elementor-widget-container">
                                            <div class="elementor-spacer">
                                                <div class="elementor-spacer-inner"></div>
                                            </div>
                                        </div>
                                    </div>
                                    
<!--                                    <section class="elementor-section elementor-inner-section elementor-element elementor-element-79e16a5 elementor-section-boxed elementor-section-height-default elementor-section-height-default" data-id="79e16a5" data-element_type="section">
                                        <div class="elementor-container elementor-column-gap-default">
                                            <div class="elementor-row">
                                                <div class="elementor-column elementor-col-50 elementor-inner-column elementor-element elementor-element-5d3db10" data-id="5d3db10" data-element_type="column">
                                                    <div class="elementor-column-wrap elementor-element-populated">
                                                        <div class="elementor-widget-wrap">
                                                            <div class="elementor-element elementor-element-38eb3e3 elementor-widget elementor-widget-image" data-id="38eb3e3" data-element_type="widget" data-widget_type="image.default">
                                                                <div class="elementor-widget-container">
                                                                    <div class="elementor-image">
                                                                        <img width="300" height="150" src="https://i0.wp.com/www.13cabs.com.au/wp-content/uploads/2021/10/AppStore-Badge-1.png?resize=300%2C150&amp;ssl=1" class="attachment-large size-large jetpack-lazy-image entered lazyloaded jetpack-lazy-image--handled" alt="" data-recalc-dims="1" data-ll-status="loaded" data-lazy-loaded="1" loading="eager"></div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                
                                                <div class="elementor-column elementor-col-50 elementor-inner-column elementor-element elementor-element-159dbae" data-id="159dbae" data-element_type="column">
                                                    <div class="elementor-column-wrap">
                                                        <div class="elementor-widget-wrap">
                                                        </div>
                                                    </div>
                                                </div>
                                                
                                            </div>
                                        </div>
                                    </section>-->
                                    
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            

    <section data-dce-background-color="#FFFFFF" class="elementor-section elementor-top-section elementor-element elementor-element-3a9ca63 elementor-section-boxed elementor-section-height-default elementor-section-height-default" data-id="3a9ca63" data-element_type="section" data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">
        <div class="elementor-container elementor-column-gap-default">
            <div class="elementor-row">
                <div class="elementor-column elementor-col-100 elementor-top-column elementor-element elementor-element-0778825" data-id="0778825" data-element_type="column">
                    <div class="elementor-column-wrap elementor-element-populated">
                        <div class="elementor-widget-wrap">
                            <div class="elementor-element elementor-element-4e08199 elementor-widget elementor-widget-spacer" data-id="4e08199" data-element_type="widget" data-widget_type="spacer.default">
                                <div class="elementor-widget-container">
                                    <div class="elementor-spacer">
                                        <div class="elementor-spacer-inner"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>    
    
    <section class="elementor-section elementor-top-section elementor-element elementor-element-783bfd2 elementor-section-boxed elementor-section-height-default elementor-section-height-default" data-id="783bfd2" data-element_type="section" data-settings="{&quot;background_background&quot;:&quot;classic&quot;}" style="background-color: #EDEDEB">
        <div class="elementor-container elementor-column-gap-default">
            <div class="elementor-row">
                <div class="elementor-column elementor-col-50 elementor-top-column elementor-element elementor-element-7a50920" data-id="7a50920" data-element_type="column">
                    <div class="elementor-column-wrap elementor-element-populated">
                        <div class="elementor-widget-wrap">
                            <div class="elementor-element elementor-element-2c11e45 elementor-widget elementor-widget-spacer" data-id="2c11e45" data-element_type="widget" data-widget_type="spacer.default">
                                <div class="elementor-widget-container">
                                    <div class="elementor-spacer">
                                        <div class="elementor-spacer-inner"></div>
                                    </div>
                                </div>
                            </div>
                            <div class="elementor-element elementor-element-ef88277 elementor-widget elementor-widget-heading" data-id="ef88277" data-element_type="widget" data-widget_type="heading.default">
                                <div class="elementor-widget-container">
                                    <h5 class="elementor-heading-title elementor-size-default" style="color: black">We're here to help you</h5>		
                                </div>
                            </div>
                            <div class="elementor-element elementor-element-fb4d607 elementor-align-left elementor-icon-list--layout-traditional elementor-list-item-link-full_width elementor-widget elementor-widget-icon-list" data-id="fb4d607" data-element_type="widget" data-widget_type="icon-list.default">
                                <div class="elementor-widget-container">
                                    <ul class="elementor-icon-list-items">
                                        <li class="elementor-icon-list-item">
                                            <span class="elementor-icon-list-icon">
                                                <i aria-hidden="true" class="fas fa-chevron-circle-right" style="color: #f58200"></i>		
                                            </span>
                                            <span class="elementor-icon-list-text" style="color: black">24/7 customer support - speak to a real person!</span>
                                        </li>
                                        <li class="elementor-icon-list-item">
                                            <span class="elementor-icon-list-icon">
                                                <i aria-hidden="true" class="fas fa-chevron-circle-right" style="color: #f58200"></i>
                                            </span>
                                            <span class="elementor-icon-list-text" style="color: black">Personalised service</span>
                                        </li>
                                        <li class="elementor-icon-list-item">
                                            <span class="elementor-icon-list-icon">
                                                <i aria-hidden="true" class="fas fa-chevron-circle-right" style="color: #f58200"></i>						
                                            </span>
                                            <span class="elementor-icon-list-text" style="color: black">Trained professionals</span>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                            <div data-dce-background-color="#f58200" class="elementor-element elementor-element-269b0e6 elementor-align-left elementor-widget elementor-widget-button" data-id="269b0e6" data-element_type="widget" data-widget_type="button.default">
                                <div class="elementor-widget-container">
                                    <div class="elementor-button-wrapper">
                                        <a style="background-color: #f58200;" href="https://tawk.to/chat/629d0128b0d10b6f3e75cde0/1g4qkp25m" target="_blank" class="elementor-button-link elementor-button elementor-size-md" role="button">
                                            <span class="elementor-button-content-wrapper">
                                                <span class="elementor-button-text">Contact Support</span>
                                            </span>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="elementor-column elementor-col-50 elementor-top-column elementor-element elementor-element-7fb4dd4" data-id="7fb4dd4" data-element_type="column">
                    <div class="elementor-column-wrap elementor-element-populated">
                        <div class="elementor-widget-wrap">
                            <div class="elementor-element elementor-element-10ef909 elementor-widget elementor-widget-spacer" data-id="10ef909" data-element_type="widget" data-widget_type="spacer.default">
                                <div class="elementor-widget-container">
                                    <div class="elementor-spacer">
                                        <div class="elementor-spacer-inner"></div>
                                    </div>
                                </div>
                            </div>
                            <div class="elementor-element elementor-element-c53be55 elementor-widget elementor-widget-image" data-id="c53be55" data-element_type="widget" data-widget_type="image.default">
                                <div class="elementor-widget-container">
                                    <div class="elementor-image">
                                        <img width="550" height="367" src="<?php echo base_url('uploads/other_images/support_image.jpg') ?>" class="attachment-full size-full jetpack-lazy-image jetpack-lazy-image--handled entered lazyloaded" alt="" loading="eager" data-ll-status="loaded">
                                             <!--srcset="https://i0.wp.com/www.13cabs.com.au/wp-content/uploads/2021/06/Customer-Service.jpg?w=550&amp;ssl=1 550w, https://i0.wp.com/www.13cabs.com.au/wp-content/uploads/2021/06/Customer-Service.jpg?resize=300%2C200&amp;ssl=1 300w" data-recalc-dims="1" data-lazy-loaded="1" sizes="(max-width: 550px) 100vw, 550px"--> 
                                             														
                                    </div>
                                </div>
                            </div>
                            <div class="elementor-element elementor-element-867e54a elementor-widget elementor-widget-spacer" data-id="867e54a" data-element_type="widget" data-widget_type="spacer.default">
                                <div class="elementor-widget-container">
                                    <div class="elementor-spacer">
                                        <div class="elementor-spacer-inner"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>    


            <section style="margin-top: 20px;" class="elementor-section elementor-top-section elementor-element elementor-element-0a27d89 elementor-section-boxed elementor-section-height-default elementor-section-height-default" data-id="0a27d89" data-element_type="section">
                <div class="elementor-container elementor-column-gap-default">
                    <div class="elementor-row">

                        <div class="elementor-column elementor-col-33 elementor-top-column elementor-element elementor-element-f89310b" data-id="f89310b" data-element_type="column">
                            <div class="elementor-column-wrap elementor-element-populated">
                                <div class="elementor-widget-wrap">
                                    <div class="elementor-element elementor-element-eedb523 elementor-widget elementor-widget-image" data-id="eedb523" data-element_type="widget" data-widget_type="image.default">
                                        <div class="elementor-widget-container">
                                            <div class="elementor-image">
                                                <img width="53" height="142" src="<?php echo base_url('uploads/other_images/safety_icon_1.png'); ?>" class="attachment-large size-large jetpack-lazy-image entered lazyloaded jetpack-lazy-image--handled" alt="" data-recalc-dims="1" data-ll-status="loaded" data-lazy-loaded="1" loading="eager">														
                                            </div>
                                        </div>
                                    </div>

                                    <div class="elementor-element elementor-element-95abd90 elementor-widget elementor-widget-heading" data-id="95abd90" data-element_type="widget" data-widget_type="heading.default">
                                        <div class="elementor-widget-container">
                                            <h5 class="elementor-heading-title elementor-size-default" style="text-align: center; color: #f58200">Safety Comes First</h5>		
                                        </div>
                                    </div>

                                    <div class="elementor-element elementor-element-0aca56e elementor-widget elementor-widget-heading" data-id="0aca56e" data-element_type="widget" data-widget_type="heading.default">
                                        <div class="elementor-widget-container">
                                            <p>Travel with confidence knowing that your safety is our first priority. A top-notch service is completed by strict health and cleanliness standards. Vetted, trained, and insured drivers. From premium every day to high-end executive cars-the choice is all yours.</p>		
                                        </div>
                                    </div>
                                    
                                    <div style="text-align: center" data-dce-background-color="#FF8500" class="elementor-element elementor-element-59b6c8f elementor-align-left elementor-widget elementor-widget-button" data-id="59b6c8f" data-element_type="widget" data-widget_type="button.default">
                                        <div class="elementor-widget-container">
                                            <div class="elementor-button-wrapper">
                                                <a style="background-color: #f58200;" href="https://yabbie.co.uk/make-a-booking" class="elementor-button-link elementor-button elementor-size-md" role="button">
                                                    <span class="elementor-button-content-wrapper">
                                                        <span class="elementor-button-text">Book Your Ride Now</span>
                                                    </span>
                                                </a>
                                            </div>
                                        </div>
                                    </div>                                                                        

                                </div>
                            </div>
                        </div>

                        <div class="elementor-column elementor-col-33 elementor-top-column elementor-element elementor-element-6a6fefe" data-id="6a6fefe" data-element_type="column">
                            <div class="elementor-column-wrap elementor-element-populated">
                                <div class="elementor-widget-wrap">
                                    <div class="elementor-element elementor-element-e697eb0 elementor-widget elementor-widget-image" data-id="e697eb0" data-element_type="widget" data-widget_type="image.default">
                                        <div class="elementor-widget-container">
                                            <div class="elementor-image">
                                                <img width="80" height="142" src="<?php echo base_url('uploads/other_images/business_account_icon.png'); ?>" class="attachment-large size-large jetpack-lazy-image entered lazyloaded jetpack-lazy-image--handled" alt="" data-recalc-dims="1" data-ll-status="loaded" data-lazy-loaded="1" loading="eager">														
                                            </div>
                                        </div>
                                    </div>
                                    <div class="elementor-element elementor-element-ea911ac elementor-widget elementor-widget-heading" data-id="ea911ac" data-element_type="widget" data-widget_type="heading.default">
                                        <div class="elementor-widget-container">
                                            <h5 class="elementor-heading-title elementor-size-default" style="text-align: center; ; color: #f58200">Open Business Account</h5>		
                                        </div>
                                    </div>
                                    <div class="elementor-element elementor-element-607890d elementor-widget elementor-widget-heading" data-id="607890d" data-element_type="widget" data-widget_type="heading.default">
                                        <div class="elementor-widget-container">
                                            <p>Offering convenience, safety, and adaptability for employers to control how their employees travel. Ready to embark on a journey with us?</p>		
                                        </div>
                                    </div>
                                    
                                    <div style="text-align: center" data-dce-background-color="#FF8500" class="elementor-element elementor-element-59b6c8f elementor-align-left elementor-widget elementor-widget-button" data-id="59b6c8f" data-element_type="widget" data-widget_type="button.default">
                                        <div class="elementor-widget-container">
                                            <div class="elementor-button-wrapper">
                                                <a style="background-color: #f58200;" href="https://yabbie.co.uk/business-accounts" class="elementor-button-link elementor-button elementor-size-md" role="button">
                                                    <span class="elementor-button-content-wrapper">
                                                        <span class="elementor-button-text">Learn More</span>
                                                    </span>
                                                </a>
                                            </div>
                                        </div>
                                    </div>                                    
                                    
                                </div>
                            </div>
                        </div>

                        <div class="elementor-column elementor-col-33 elementor-top-column elementor-element elementor-element-86acfc1" data-id="86acfc1" data-element_type="column">
                            <div class="elementor-column-wrap elementor-element-populated">
                                <div class="elementor-widget-wrap">
                                    
                                    <div class="elementor-element elementor-element-b81bb6b elementor-widget elementor-widget-image" data-id="b81bb6b" data-element_type="widget" data-widget_type="image.default">
                                        <div class="elementor-widget-container">
                                            <div class="elementor-image">
                                                <img width="75" height="142" src="<?php echo base_url('uploads/other_images/driver_icon.png'); ?>" class="attachment-large size-large jetpack-lazy-image entered lazyloaded jetpack-lazy-image--handled" alt="" data-recalc-dims="1" data-ll-status="loaded" data-lazy-loaded="1" loading="eager">														
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="elementor-element elementor-element-811c4d7 elementor-widget elementor-widget-heading" data-id="811c4d7" data-element_type="widget" data-widget_type="heading.default">
                                        <div class="elementor-widget-container">
                                            <h5 class="elementor-heading-title elementor-size-default" style="text-align: center; ; color: #f58200">Drive with Us</h5>		
                                        </div>
                                    </div>
                                    
                                    <div class="elementor-element elementor-element-bd25470 elementor-widget elementor-widget-heading" data-id="bd25470" data-element_type="widget" data-widget_type="heading.default">
                                        <div class="elementor-widget-container">
                                            <p>Apply right away to begin your new career and become a part of our committed team of professional drivers. Join us as you set off on your new trip.</p>		
                                        </div>
                                    </div>
                                    
                                    <div style="text-align: center" data-dce-background-color="#FF8500" class="elementor-element elementor-element-59b6c8f elementor-align-left elementor-widget elementor-widget-button" data-id="59b6c8f" data-element_type="widget" data-widget_type="button.default">
                                        <div class="elementor-widget-container">
                                            <div class="elementor-button-wrapper">
                                                <a style="background-color: #f58200;" href="https://yabbie.co.uk/apply-now" class="elementor-button-link elementor-button elementor-size-md" role="button">
                                                    <span class="elementor-button-content-wrapper">
                                                        <span class="elementor-button-text">Apply Now</span>
                                                    </span>
                                                </a>
                                            </div>
                                        </div>
                                    </div>                                    
                                    
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </section>

        </div><!-- .wf-container -->
    </div><!-- .wf-wrap -->


</div><!-- #main -->


