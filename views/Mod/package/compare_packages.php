<?php 

//echo "<pre>";
//print_r($result);
//die();

?>
<?php $CI = & get_instance(); ?>

<style>

    .cke_contents{
        max-height: 350px;
    }

</style>
<div class="page-title">

    <div class="title-env">
        <h1 class="title">Compare Packages</h1>
        <!--<p class="description">Plain text boxes, select dropdowns and other basic form elements</p>-->
    </div>

    <div class="breadcrumb-env">

        <ol class="breadcrumb bc-1">

            <li>
                <a href="#"><i class="fa-home"></i>Home</a>
            </li>

            <li>
                <a href="#">Packages</a>
            </li>

            <li class="active">
                <strong>Compare Packages</strong>
            </li>

        </ol>

    </div>

</div>

<div class="row">
    <div class="col-sm-12">

        <div class="panel panel-default">

            <div class="panel-heading" style="padding-bottom: 0px">

                <div class="col-md-6">
                    <h3 class="panel-title" style="margin-top: 9px; margin-left: -14px">Compare Packages</h3>
                </div>                

                <div class="col-md-6">
                    <div class="panel-options">
                        <div class="form-group pull-right">                       
                            <a href="<?php echo base_url('Mod/Packages/manage'); ?>" style="" class="btn btn-white btn-single" > Manage Packages</a>                    
                        </div>
                    </div>
                </div>


            </div>

            <div class="panel-body">

                <?php if($this->session->flashdata('compare_packages')): ?>
                
                    <div class="alert alert-info">
                      <strong>Congratulations!</strong> <?php echo $this->session->flashdata('compare_packages'); ?>
                    </div>                
                
                <?php endif; ?>
                
                <form action="<?php echo base_url('Mod/Packages/compare_packages') ?>" method="post" enctype="multipart/form-data" class="form-horizontal">

                    <div class="col-md-12" style="margin-top: 10px; margin-bottom: 10px;">

                        <div class="col-md-2" style="background: #368ca3; border: 2px solid #FFF; height: 68px; display : flex; align-items : center;">
                            <p style="color: white; font-size: 24px; text-align: center">Features</p>
                        </div>

                        <div class="col-md-2" style="border: 1px none #000;background-color: #368ca3;text-align: center; height: 68px;  border: 2px solid #FFF; display : flex; align-items : center;">
                            <p style="color: white; font-size: 24px; text-align: center;">Digital</p>
                        </div>

                        <div class="col-md-2" style="background: #368ca3; border: 2px solid #FFF; height: 68px; display : flex; align-items : center; ">
                            <p style="color: white; font-size: 24px; text-align: center">Digital & Print</p>
                        </div>

                        <div class="col-md-2" style="background: #368ca3; border: 2px solid #FFF; height: 68px; display : flex; align-items : center; ">
                            <p style="color: white; font-size: 24px; text-align: center">Privacy</p>
                        </div>

                        <div class="col-md-2" style="background: #368ca3; border: 2px solid #FFF; height: 68px; display : flex; align-items : center; ">
                            <p style="color: white; font-size: 24px; text-align: center">Fully Inclusive</p>
                        </div>

                        <div class="col-md-2" style="background: #368ca3; border: 2px solid #FFF; height: 68px; display : flex; align-items : center; ">
                            <p style="color: white; font-size: 24px; text-align: center">International</p>
                        </div>

                    </div>

                    <div class="col-md-12" style=" margin-bottom: 10px;">

                        <div class="col-md-2" style="background: #368ca3; border: 2px solid #FFF; height: 68px; display : flex; align-items : center;">
                            <p style="color: white; font-size: 14px; text-align: left;font-weight: bold">Companies House £13 fee included</p>
                        </div>

                        <div class="col-md-2" style="vertical-align: middle; border: 2px solid #FFF; margin-top: 17px">

                            <div class="form-group">

                                <select name="companies_house_digital" class="form-control">
                                    <option value="">Select Digital</option>
                                    <option <?php echo $CI->checkSelected('companies_house_digital', @$result[0]->package_digital, $data = "Yes") ?> value="Yes">Yes</option>
                                    <option <?php echo $CI->checkSelected('companies_house_digital', @$result[0]->package_digital, $data = "No") ?> value="No">No</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-2" style="border: 2px solid #FFF; margin-top: 17px">
                            <div class="form-group">
                                <select name="companies_house_digital_print" class="form-control">
                                    <option value="">Select Digital & Print</option>
                                    <option <?php echo $CI->checkSelected('companies_house_digital_print', @$result[0]->package_digital_print, $data = "Yes") ?> value="Yes">Yes</option>
                                    <option <?php echo $CI->checkSelected('companies_house_digital_print', @$result[0]->package_digital_print, $data = "No") ?> value="No">No</option>
                                </select>

                            </div>
                        </div>

                        <div class="col-md-2" style="border: 2px solid #FFF; margin-top: 17px">
                            <div class="form-group">
                                <select name="companies_house_privacy" class="form-control">
                                    <option value="">Select Privacy</option>
                                    <option <?php echo $CI->checkSelected('companies_house_privacy', @$result[0]->package_privacy, $data = "Yes") ?> value="Yes">Yes</option>
                                    <option <?php echo $CI->checkSelected('companies_house_privacy', @$result[0]->package_privacy, $data = "No") ?> value="No">No</option>
                                </select>

                            </div>
                        </div>

                        <div class="col-md-2" style="border: 2px solid #FFF; margin-top: 17px">
                            <div class="form-group">
                                <select name="companies_house_fully_inclusive" class="form-control">
                                    <option value="">Select Fully Inclusive</option>
                                    <option <?php echo $CI->checkSelected('companies_house_fully_inclusive', @$result[0]->package_privacy, $data = "Yes") ?> value="Yes">Yes</option>
                                    <option <?php echo $CI->checkSelected('companies_house_fully_inclusive', @$result[0]->package_fully_inclusive, $data = "No") ?> value="No">No</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-2" style="border: 2px solid #FFF; margin-top: 17px">
                            <div class="form-group">
                                <select name="companies_house_international" class="form-control">
                                    <option value="">Select International</option>
                                    <option <?php echo $CI->checkSelected('companies_house_international', @$result[0]->package_international, $data = "Yes") ?> value="Yes">Yes</option>
                                    <option <?php echo $CI->checkSelected('companies_house_international', @$result[0]->package_international, $data = "No") ?> value="No">No</option>
                                </select>
                            </div>
                        </div>

                    </div>

                    <div class="col-md-12" style="margin-bottom: 10px;">

                        <div class="col-md-2" style="background: #368ca3; border: 2px solid #FFF; height: 68px; display : flex; align-items : center;">
                            <p style="color: white; font-size: 14px; text-align: left; font-weight: bold">Ready to trade company</p>
                        </div>

                        <div class="col-md-2" style="vertical-align: middle; border: 2px solid #FFF; margin-top: 17px">

                            <div class="form-group">

                                <select name="ready_to_trade_company_digital" class="form-control">
                                    <option value="">Select Digital</option>
                                    <option <?php echo $CI->checkSelected('ready_to_trade_company_digital', @$result[1]->package_digital, $data = "Yes") ?> value="Yes">Yes</option>
                                    <option <?php echo $CI->checkSelected('ready_to_trade_company_digital', @$result[1]->package_digital, $data = "No") ?> value="No">No</option>
                                </select>
                            </div>

                        </div>

                        <div class="col-md-2" style="border: 2px solid #FFF; margin-top: 17px">
                            <div class="form-group">
                                <select name="ready_to_trade_company_digital_print" class="form-control">
                                    <option value="">Select Digital & Print</option>
                                    <option <?php echo $CI->checkSelected('ready_to_trade_company_digital_print', @$result[1]->package_digital_print, $data = "Yes") ?>  value="Yes">Yes</option>
                                    <option <?php echo $CI->checkSelected('ready_to_trade_company_digital_print', @$result[1]->package_digital_print, $data = "No") ?>  value="No">No</option>
                                </select>

                            </div>
                        </div>

                        <div class="col-md-2" style="border: 2px solid #FFF; margin-top: 17px">
                            <div class="form-group">
                                <select name="ready_to_trade_company_privacy" class="form-control">
                                    <option value="">Select Privacy</option>
                                    <option <?php echo $CI->checkSelected('ready_to_trade_company_privacy', @$result[1]->package_privacy, $data = "Yes") ?> value="Yes">Yes</option>
                                    <option <?php echo $CI->checkSelected('ready_to_trade_company_privacy', @$result[1]->package_privacy, $data = "No") ?> value="No">No</option>
                                </select>

                            </div>
                        </div>

                        <div class="col-md-2" style="border: 2px solid #FFF; margin-top: 17px">
                            <div class="form-group">
                                <select name="ready_to_trade_fully_inclusive" class="form-control">
                                    <option value="">Select Fully Inclusive</option>
                                    <option <?php echo $CI->checkSelected('ready_to_trade_fully_inclusive', @$result[1]->package_fully_inclusive, $data = "Yes") ?> value="Yes">Yes</option>
                                    <option <?php echo $CI->checkSelected('ready_to_trade_fully_inclusive', @$result[1]->package_fully_inclusive, $data = "No") ?> value="No">No</option>
                                </select>

                            </div>
                        </div>

                        <div class="col-md-2" style="border: 2px solid #FFF; margin-top: 17px">
                            <div class="form-group">
                                <select name="ready_to_trade_international" class="form-control">
                                    <option value="">Select International</option>
                                    <option <?php echo $CI->checkSelected('ready_to_trade_international', @$result[1]->package_international, $data = "Yes") ?> value="Yes">Yes</option>
                                    <option <?php echo $CI->checkSelected('ready_to_trade_international', @$result[1]->package_international, $data = "No") ?> value="No">No</option>
                                </select>

                            </div>
                        </div>

                    </div>

                    <div class="col-md-12" style="margin-bottom: 10px;">

                        <div class="col-md-2" style="background: #368ca3; border: 2px solid #FFF; height: 68px; ; display : flex; align-items : center;">
                            <p style="color: white; font-size: 14px; text-align: left ; font-weight: bold">Fast online formation. No signatures or paperwork required</p>
                        </div>

                        <div class="col-md-2" style="vertical-align: middle; border: 2px solid #FFF; margin-top: 17px">

                            <div class="form-group">

                                <select name="fast_online_formation_digital" class="form-control">
                                    <option value="">Select Digital</option>
                                    <option <?php echo $CI->checkSelected('fast_online_formation_digital', @$result[2]->package_digital, $data = "Yes") ?> value="Yes">Yes</option>
                                    <option <?php echo $CI->checkSelected('fast_online_formation_digital', @$result[2]->package_digital, $data = "No") ?> value="No">No</option>
                                </select>
                            </div>

                        </div>

                        <div class="col-md-2" style="border: 2px solid #FFF; margin-top: 17px">
                            <div class="form-group">
                                <select name="fast_online_formation_digital_print" class="form-control">
                                    <option value="">Select Digital & Print</option>
                                    <option <?php echo $CI->checkSelected('fast_online_formation_digital_print', @$result[2]->package_digital_print, $data = "Yes") ?> value="Yes">Yes</option>
                                    <option <?php echo $CI->checkSelected('fast_online_formation_digital_print', @$result[2]->package_digital_print, $data = "No") ?> value="No">No</option>
                                </select>

                            </div>
                        </div>

                        <div class="col-md-2" style="border: 2px solid #FFF; margin-top: 17px">
                            <div class="form-group">
                                <select name="fast_online_formation_privacy" class="form-control">
                                    <option value="">Select Privacy</option>
                                    <option <?php echo $CI->checkSelected('fast_online_formation_privacy', @$result[2]->package_privacy, $data = "Yes") ?> value="Yes">Yes</option>
                                    <option <?php echo $CI->checkSelected('fast_online_formation_privacy', @$result[2]->package_privacy, $data = "No") ?> value="No">No</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-2" style="border: 2px solid #FFF; margin-top: 17px">
                            <div class="form-group">
                                <select name="fast_online_formation_fully_inclusive" class="form-control">
                                    <option value="">Select Fully Inclusive</option>
                                    <option <?php echo $CI->checkSelected('fast_online_formation_fully_inclusive', @$result[2]->package_fully_inclusive, $data = "Yes") ?> value="Yes">Yes</option>
                                    <option <?php echo $CI->checkSelected('fast_online_formation_fully_inclusive', @$result[2]->package_fully_inclusive, $data = "No") ?> value="No">No</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-2" style="border: 2px solid #FFF; margin-top: 17px">
                            <div class="form-group">
                                <select name="fast_online_formation_international" class="form-control">
                                    <option value="">Select International</option>
                                    <option <?php echo $CI->checkSelected('fast_online_formation_international', @$result[2]->package_international, $data = "Yes") ?> value="Yes">Yes</option>
                                    <option <?php echo $CI->checkSelected('fast_online_formation_international', @$result[2]->package_international, $data = "No") ?> value="No">No</option>
                                </select>
                            </div>
                        </div>

                    </div>

                    <div class="col-md-12" style="margin-bottom: 10px;">

                        <div class="col-md-2" style="background: #368ca3; border: 2px solid #FFF; height: 68px; display : flex; align-items : center; ">
                            <p style="color: white; font-size: 14px; text-align: left; font-weight: bold">All company documents sent to you by email</p>
                        </div>

                        <div class="col-md-2" style="vertical-align: middle; border: 2px solid #FFF; margin-top: 17px">

                            <div class="form-group">

                                <select name="company_documents_digital" class="form-control">
                                    <option value="">Select Digital</option>
                                    <option <?php echo $CI->checkSelected('company_documents_digital', @$result[3]->package_digital, $data = "Yes") ?> value="Yes">Yes</option>
                                    <option <?php echo $CI->checkSelected('company_documents_digital', @$result[3]->package_digital, $data = "No") ?> value="No">No</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-2" style="border: 2px solid #FFF; margin-top: 17px">
                            <div class="form-group">
                                <select name="company_documents_digital_print" class="form-control">
                                    <option value="">Select Digital & Print</option>
                                    <option <?php echo $CI->checkSelected('company_documents_digital_print', @$result[3]->package_digital_print, $data = "Yes") ?> value="Yes">Yes</option>
                                    <option <?php echo $CI->checkSelected('company_documents_digital_print', @$result[3]->package_digital_print, $data = "No") ?> value="No">No</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-2" style="border: 2px solid #FFF; margin-top: 17px">
                            <div class="form-group">
                                <select name="company_documents_privacy" class="form-control">
                                    <option value="">Select Privacy</option>
                                    <option <?php echo $CI->checkSelected('company_documents_privacy', @$result[3]->package_privacy, $data = "Yes") ?> value="Yes">Yes</option>
                                    <option <?php echo $CI->checkSelected('company_documents_privacy', @$result[3]->package_privacy, $data = "No") ?> value="No">No</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-2" style="border: 2px solid #FFF; margin-top: 17px">
                            <div class="form-group">
                                <select name="company_documents_fully_inclusive" class="form-control">
                                    <option value="">Select Fully Inclusive</option>
                                    <option <?php echo $CI->checkSelected('company_documents_fully_inclusive', @$result[3]->package_fully_inclusive, $data = "Yes") ?> value="Yes">Yes</option>
                                    <option <?php echo $CI->checkSelected('company_documents_fully_inclusive', @$result[3]->package_fully_inclusive, $data = "No") ?> value="No">No</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-2" style="border: 2px solid #FFF; margin-top: 17px">
                            <div class="form-group">
                                <select name="company_documents_international" class="form-control">
                                    <option value="">Select International</option>
                                    <option <?php echo $CI->checkSelected('company_documents_international', @$result[3]->package_international, $data = "Yes") ?> value="Yes">Yes</option>
                                    <option <?php echo $CI->checkSelected('company_documents_international', @$result[3]->package_international, $data = "No") ?> value="No">No</option>
                                </select>
                            </div>
                        </div>

                    </div>

                    <div class="col-md-12" style="margin-bottom: 10px;">

                        <div class="col-md-2" style="background: #368ca3; border: 2px solid #FFF; height: 68px; display : flex; align-items : center; ">
                            <p style="color: white; font-size: 14px; text-align: left; font-weight: bold">Free cancelation</p>
                        </div>

                        <div class="col-md-2" style="vertical-align: middle; border: 2px solid #FFF; margin-top: 17px">
                            <div class="form-group">

                                <select name="free_cancelation_digital" class="form-control">
                                    <option value="">Select Digital</option>
                                    <option <?php echo $CI->checkSelected('free_cancelation_digital', @$result[4]->package_digital, $data = "Yes") ?> value="Yes">Yes</option>
                                    <option <?php echo $CI->checkSelected('free_cancelation_digital', @$result[4]->package_digital, $data = "No") ?> value="No">No</option>
                                    <option <?php echo $CI->checkSelected('free_cancelation_digital', @$result[4]->package_digital, $data = "Free Cancellation Protection") ?> value="Free Cancellation Protection">Free Cancellation Protection</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-2" style="border: 2px solid #FFF; margin-top: 17px">
                            <div class="form-group">
                                <select name="free_cancelation_digital_print" class="form-control">
                                    <option value="">Select Digital & Print</option>
                                    <option <?php echo $CI->checkSelected('free_cancelation_digital_print', @$result[4]->package_digital_print, $data = "Yes") ?> value="Yes">Yes</option>
                                    <option <?php echo $CI->checkSelected('free_cancelation_digital_print', @$result[4]->package_digital_print, $data = "No") ?> value="No">No</option>
                                    <option <?php echo $CI->checkSelected('free_cancelation_digital_print', @$result[4]->package_digital_print, $data = "Free Cancellation Protection") ?> value="Free Cancellation Protection">Free Cancellation Protection</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-2" style="border: 2px solid #FFF; margin-top: 17px">
                            <div class="form-group">
                                <select name="free_cancelation_privacy" class="form-control">
                                    <option value="">Select Privacy</option>
                                    <option <?php echo $CI->checkSelected('free_cancelation_privacy', @$result[4]->package_privacy, $data = "Yes") ?> value="Yes">Yes</option>
                                    <option <?php echo $CI->checkSelected('free_cancelation_privacy', @$result[4]->package_privacy, $data = "No") ?> value="No">No</option>
                                    <option <?php echo $CI->checkSelected('free_cancelation_privacy', @$result[4]->package_privacy, $data = "Free Cancellation Protection") ?> value="Free Cancellation Protection">Free Cancellation Protection</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-2" style="border: 2px solid #FFF; margin-top: 17px">
                            <div class="form-group">
                                <select name="free_cancelation_fully_inclusive" class="form-control">
                                    <option value="">Select Fully Inclusive</option>
                                    <option <?php echo $CI->checkSelected('free_cancelation_fully_inclusive', @$result[4]->package_fully_inclusive, $data = "Yes") ?> value="Yes">Yes</option>
                                    <option <?php echo $CI->checkSelected('free_cancelation_fully_inclusive', @$result[4]->package_fully_inclusive, $data = "No") ?> value="No">No</option>
                                    <option <?php echo $CI->checkSelected('free_cancelation_fully_inclusive', @$result[4]->package_fully_inclusive, $data = "Free Cancellation Protection") ?> value="Free Cancellation Protection">Free Cancellation Protection</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-2" style="border: 2px solid #FFF; margin-top: 17px">
                            <div class="form-group">
                                <select name="free_cancelation_international" class="form-control">
                                    <option value="">Select International</option>
                                    <option <?php echo $CI->checkSelected('free_cancelation_international', @$result[4]->package_international, $data = "Yes") ?> value="Yes">Yes</option>
                                    <option <?php echo $CI->checkSelected('free_cancelation_international', @$result[4]->package_international, $data = "No") ?> value="No">No</option>
                                    <option <?php echo $CI->checkSelected('free_cancelation_international', @$result[4]->package_international, $data = "Free Cancellation Protection") ?> value="Free Cancellation Protection">Free Cancellation Protection</option>
                                </select>
                            </div>
                        </div>

                    </div>

                    <div class="col-md-12" style="margin-bottom: 10px;">

                        <div class="col-md-2" style="background: #368ca3; border: 2px solid #FFF; height: 68px; display : flex; align-items : center; ">
                            <p style="color: white; font-size: 14px; text-align: left; font-weight: bold">Free business bank account with up to £155 cashback</p>
                        </div>

                        <div class="col-md-2" style="vertical-align: middle; border: 2px solid #FFF; margin-top: 17px">
                            <div class="form-group">

                                <select name="free_business_bank_account_digital" class="form-control">
                                    <option value="">Select Digital</option>
                                    <option <?php echo $CI->checkSelected('free_business_bank_account_digital', @$result[5]->package_digital, $data = "Yes") ?> value="Yes">Yes</option>
                                    <option <?php echo $CI->checkSelected('free_business_bank_account_digital', @$result[5]->package_digital, $data = "No") ?> value="No">No</option>
                                    <option <?php echo $CI->checkSelected('free_business_bank_account_digital', @$result[5]->package_digital, $data = "€55 Cash Back") ?> value="€55 Cash Back">€55 Cash Back</option>
                                    <option <?php echo $CI->checkSelected('free_business_bank_account_digital', @$result[5]->package_digital, $data = "€155 Up To Cash Back") ?> value="€155 Up To Cash Back">€155 Up To Cash Back</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-2" style="border: 2px solid #FFF; margin-top: 17px">
                            <div class="form-group">
                                <select name="free_business_bank_account_digital_print" class="form-control">
                                    <option value="">Select Digital & Print</option>
                                    <option <?php echo $CI->checkSelected('free_business_bank_account_digital_print', @$result[5]->package_digital_print, $data = "Yes") ?> value="Yes">Yes</option>
                                    <option <?php echo $CI->checkSelected('free_business_bank_account_digital_print', @$result[5]->package_digital_print, $data = "No") ?> value="No">No</option>
                                    <option <?php echo $CI->checkSelected('free_business_bank_account_digital_print', @$result[5]->package_digital_print, $data = "€55 Cash Back") ?> value="€55 Cash Back">€55 Cash Back</option>
                                    <option <?php echo $CI->checkSelected('free_business_bank_account_digital_print', @$result[5]->package_digital_print, $data = "€155 Up To Cash Back") ?> value="€155 Up To Cash Back">€155 Up To Cash Back</option>                                    
                                </select>
                            </div>
                        </div>

                        <div class="col-md-2" style="border: 2px solid #FFF; margin-top: 17px">
                            <div class="form-group">
                                <select name="free_business_bank_account_privacy" class="form-control">
                                    <option value="">Select Privacy</option>
                                    <option <?php echo $CI->checkSelected('free_business_bank_account_privacy', @$result[5]->package_privacy, $data = "Yes") ?> value="Yes">Yes</option>
                                    <option <?php echo $CI->checkSelected('free_business_bank_account_privacy', @$result[5]->package_privacy, $data = "No") ?> value="No">No</option>
                                    <option <?php echo $CI->checkSelected('free_business_bank_account_privacy', @$result[5]->package_privacy, $data = "€55 Cash Back") ?> value="€55 Cash Back">€55 Cash Back</option>
                                    <option <?php echo $CI->checkSelected('free_business_bank_account_privacy', @$result[5]->package_privacy, $data = "€155 Up To Cash Back") ?> value="€155 Up To Cash Back">€155 Up To Cash Back</option>                                    
                                </select>
                            </div>
                        </div>

                        <div class="col-md-2" style="border: 2px solid #FFF; margin-top: 17px">
                            <div class="form-group">
                                <select name="free_business_bank_account_fully_inclusive" class="form-control">
                                    <option value="">Select Fully Inclusive</option>
                                    <option <?php echo $CI->checkSelected('free_business_bank_account_fully_inclusive', @$result[5]->package_fully_inclusive, $data = "Yes") ?> value="Yes">Yes</option>
                                    <option <?php echo $CI->checkSelected('free_business_bank_account_fully_inclusive', @$result[5]->package_fully_inclusive, $data = "No") ?> value="No">No</option>
                                    <option <?php echo $CI->checkSelected('free_business_bank_account_fully_inclusive', @$result[5]->package_fully_inclusive, $data = "€55 Cash Back") ?> value="€55 Cash Back">€55 Cash Back</option>
                                    <option <?php echo $CI->checkSelected('free_business_bank_account_fully_inclusive', @$result[5]->package_fully_inclusive, $data = "€155 Up To Cash Back") ?> value="€155 Up To Cash Back">€155 Up To Cash Back</option>                                    
                                </select>
                            </div>
                        </div>

                        <div class="col-md-2" style="border: 2px solid #FFF; margin-top: 17px">
                            <div class="form-group">
                                <select name="free_business_bank_account_international" class="form-control">
                                    <option value="">Select International</option>
                                    <option <?php echo $CI->checkSelected('free_business_bank_account_international', @$result[5]->package_international, $data = "Yes") ?> value="Yes">Yes</option>
                                    <option <?php echo $CI->checkSelected('free_business_bank_account_international', @$result[5]->package_international, $data = "No") ?> value="No">No</option>
                                    <option <?php echo $CI->checkSelected('free_business_bank_account_international', @$result[5]->package_international, $data = "€55 Cash Back") ?> value="€55 Cash Back">€55 Cash Back</option>
                                    <option <?php echo $CI->checkSelected('free_business_bank_account_international', @$result[5]->package_international, $data = "€155 Up To Cash Back") ?> value="€155 Up To Cash Back">€155 Up To Cash Back</option>                                    
                                </select>
                            </div>
                        </div>

                    </div>

                    <div class="col-md-12" style="margin-bottom: 10px;">

                        <div class="col-md-2" style="background: #368ca3; border: 2px solid #FFF; height: 68px; display : flex; align-items : center; ">
                            <p style="color: white; font-size: 14px; text-align: left; font-weight: bold">Merchant account with £50 cashback (optional)</p>
                        </div>

                        <div class="col-md-2" style="vertical-align: middle; border: 2px solid #FFF; margin-top: 17px">
                            <div class="form-group">

                                <select name="merchant_account_cashback_digital" class="form-control">
                                    <option value="">Select Digital</option>
                                    <option <?php echo $CI->checkSelected('merchant_account_cashback_digital', @$result[6]->package_digital, $data = "Yes") ?> value="Yes">Yes</option>
                                    <option <?php echo $CI->checkSelected('merchant_account_cashback_digital', @$result[6]->package_digital, $data = "No") ?> value="No">No</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-2" style="border: 2px solid #FFF; margin-top: 17px">
                            <div class="form-group">
                                <select name="merchant_account_cashback_digital_print" class="form-control">
                                    <option value="">Select Digital & Print</option>
                                    <option <?php echo $CI->checkSelected('merchant_account_cashback_digital_print', @$result[6]->package_digital_print, $data = "Yes") ?> value="Yes">Yes</option>
                                    <option <?php echo $CI->checkSelected('merchant_account_cashback_digital_print', @$result[6]->package_digital_print, $data = "No") ?> value="No">No</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-2" style="border: 2px solid #FFF; margin-top: 17px">
                            <div class="form-group">
                                <select name="merchant_account_cashback_privacy" class="form-control">
                                    <option value="">Select Privacy</option>
                                    <option <?php echo $CI->checkSelected('merchant_account_cashback_privacy', @$result[6]->package_privacy, $data = "Yes") ?> value="Yes">Yes</option>
                                    <option <?php echo $CI->checkSelected('merchant_account_cashback_privacy', @$result[6]->package_privacy, $data = "No") ?> value="No">No</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-2" style="border: 2px solid #FFF; margin-top: 17px">
                            <div class="form-group">
                                <select name="merchant_account_cashback_fully_inclusive" class="form-control">
                                    <option value="">Select Fully Inclusive</option>
                                    <option <?php echo $CI->checkSelected('merchant_account_cashback_fully_inclusive', @$result[6]->package_fully_inclusive, $data = "Yes") ?> value="Yes">Yes</option>
                                    <option <?php echo $CI->checkSelected('merchant_account_cashback_fully_inclusive', @$result[6]->package_fully_inclusive, $data = "No") ?> value="No">No</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-2" style="border: 2px solid #FFF; margin-top: 17px">
                            <div class="form-group">
                                <select name="merchant_account_cashback_international" class="form-control">
                                    <option value="">Select International</option>
                                    <option <?php echo $CI->checkSelected('merchant_account_cashback_international', @$result[6]->package_international, $data = "Yes") ?> value="Yes">Yes</option>
                                    <option <?php echo $CI->checkSelected('merchant_account_cashback_international', @$result[6]->package_international, $data = "No") ?> value="No">No</option>
                                </select>
                            </div>
                        </div>

                    </div>

                    <div class="col-md-12" style="margin-bottom: 10px;">

                        <div class="col-md-2" style="background: #368ca3; border: 2px solid #FFF; height: 68px; display : flex; align-items : center; ">
                            <p style="color: white; font-size: 14px; text-align: left; font-weight: bold">Free £75 Google Adwords voucher</p>
                        </div>

                        <div class="col-md-2" style="vertical-align: middle; border: 2px solid #FFF; margin-top: 17px">
                            <div class="form-group">

                                <select name="free_google_adwords_voucher_digital" class="form-control">
                                    <option value="">Select Digital</option>
                                    <option <?php echo $CI->checkSelected('free_google_adwords_voucher_digital', @$result[7]->package_digital, $data = "Yes") ?> value="Yes">Yes</option>
                                    <option <?php echo $CI->checkSelected('free_google_adwords_voucher_digital', @$result[7]->package_digital, $data = "No") ?> value="No">No</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-2" style="border: 2px solid #FFF; margin-top: 17px">
                            <div class="form-group">
                                <select name="free_google_adwords_voucher_digital_print" class="form-control">
                                    <option value="">Select Digital & Print</option>
                                    <option <?php echo $CI->checkSelected('free_google_adwords_voucher_digital_print', @$result[7]->package_digital_print, $data = "Yes") ?> value="Yes">Yes</option>
                                    <option <?php echo $CI->checkSelected('free_google_adwords_voucher_digital_print', @$result[7]->package_digital_print, $data = "No") ?> value="No">No</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-2" style="border: 2px solid #FFF; margin-top: 17px">
                            <div class="form-group">
                                <select name="free_google_adwords_voucher_privacy" class="form-control">
                                    <option value="">Select Privacy</option>
                                    <option <?php echo $CI->checkSelected('free_google_adwords_voucher_privacy', @$result[7]->package_privacy, $data = "Yes") ?> value="Yes">Yes</option>
                                    <option <?php echo $CI->checkSelected('free_google_adwords_voucher_privacy', @$result[7]->package_privacy, $data = "No") ?> value="No">No</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-2" style="border: 2px solid #FFF; margin-top: 17px">
                            <div class="form-group">
                                <select name="free_google_adwords_voucher_fully_inclusive" class="form-control">
                                    <option value="">Select Fully Inclusive</option>
                                    <option <?php echo $CI->checkSelected('free_google_adwords_voucher_fully_inclusive', @$result[7]->package_fully_inclusive, $data = "Yes") ?> value="Yes">Yes</option>
                                    <option <?php echo $CI->checkSelected('free_google_adwords_voucher_fully_inclusive', @$result[7]->package_fully_inclusive, $data = "No") ?> value="No">No</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-2" style="border: 2px solid #FFF; margin-top: 17px">
                            <div class="form-group">
                                <select name="free_google_adwords_voucher_international" class="form-control">
                                    <option value="">Select International</option>
                                    <option <?php echo $CI->checkSelected('free_google_adwords_voucher_international', @$result[7]->package_international, $data = "Yes") ?> value="Yes">Yes</option>
                                    <option <?php echo $CI->checkSelected('free_google_adwords_voucher_international', @$result[7]->package_international, $data = "No") ?> value="No">No</option>
                                </select>
                            </div>
                        </div>

                    </div>

                    <div class="col-md-12" style="margin-bottom: 10px;">

                        <div class="col-md-2" style="background: #368ca3; border: 2px solid #FFF; height: 68px; display : flex; align-items : center; ">
                            <p style="color: white; font-size: 14px; text-align: left; font-weight: bold">Free access to online company manager</p>
                        </div>

                        <div class="col-md-2" style="vertical-align: middle; border: 2px solid #FFF; margin-top: 17px">
                            <div class="form-group">

                                <select name="free_access_to_online_company_manager_digital" class="form-control">
                                    <option value="">Select Digital</option>
                                    <option <?php echo $CI->checkSelected('free_access_to_online_company_manager_digital', @$result[8]->package_digital, $data = "Yes") ?> value="Yes">Yes</option>
                                    <option <?php echo $CI->checkSelected('free_access_to_online_company_manager_digital', @$result[8]->package_digital, $data = "No") ?> value="No">No</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-2" style="border: 2px solid #FFF; margin-top: 17px">
                            <div class="form-group">
                                <select name="free_access_to_online_company_manager_digital_print" class="form-control">
                                    <option value="">Select Digital & Print</option>
                                    <option <?php echo $CI->checkSelected('free_access_to_online_company_manager_digital_print', @$result[8]->package_digital_print, $data = "Yes") ?> value="Yes">Yes</option>
                                    <option <?php echo $CI->checkSelected('free_access_to_online_company_manager_digital_print', @$result[8]->package_digital_print, $data = "No") ?> value="No">No</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-2" style="border: 2px solid #FFF; margin-top: 17px">
                            <div class="form-group">
                                <select name="free_access_to_online_company_manager_privacy" class="form-control">
                                    <option value="">Select Privacy</option>
                                    <option <?php echo $CI->checkSelected('free_access_to_online_company_manager_privacy', @$result[8]->package_privacy, $data = "Yes") ?> value="Yes">Yes</option>
                                    <option <?php echo $CI->checkSelected('free_access_to_online_company_manager_privacy', @$result[8]->package_privacy, $data = "No") ?> value="No">No</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-2" style="border: 2px solid #FFF; margin-top: 17px">
                            <div class="form-group">
                                <select name="free_access_to_online_company_manager_fully_inclusive" class="form-control">
                                    <option value="">Select Fully Inclusive</option>
                                    <option <?php echo $CI->checkSelected('free_access_to_online_company_manager_fully_inclusive', @$result[8]->package_fully_inclusive, $data = "Yes") ?> value="Yes">Yes</option>
                                    <option <?php echo $CI->checkSelected('free_access_to_online_company_manager_fully_inclusive', @$result[8]->package_fully_inclusive, $data = "No") ?> value="No">No</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-2" style="border: 2px solid #FFF; margin-top: 17px">
                            <div class="form-group">
                                <select name="free_access_to_online_company_manager_international" class="form-control">
                                    <option value="">Select International</option>
                                    <option <?php echo $CI->checkSelected('free_access_to_online_company_manager_international', @$result[8]->package_international, $data = "Yes") ?> value="Yes">Yes</option>
                                    <option <?php echo $CI->checkSelected('free_access_to_online_company_manager_international', @$result[8]->package_international, $data = "No") ?> value="No">No</option>
                                </select>
                            </div>
                        </div>

                    </div>

                    <div class="col-md-12" style="margin-bottom: 10px;">

                        <div class="col-md-2" style="background: #368ca3; border: 2px solid #FFF; height: 68px; display : flex; align-items : center; ">
                            <p style="color: white; font-size: 14px; text-align: left; font-weight: bold">Maintain Statutory Books</p>
                        </div>

                        <div class="col-md-2" style="vertical-align: middle; border: 2px solid #FFF; margin-top: 17px">
                            <div class="form-group">
                                <select name="maintain_statutory_books_digital" class="form-control">
                                    <option value="">Select Digital</option>
                                    <option <?php echo $CI->checkSelected('maintain_statutory_books_digital', @$result[9]->package_digital, $data = "Yes") ?> value="Yes">Yes</option>
                                    <option <?php echo $CI->checkSelected('maintain_statutory_books_digital', @$result[9]->package_digital, $data = "No") ?> value="No">No</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-2" style="border: 2px solid #FFF; margin-top: 17px">
                            <div class="form-group">
                                <select name="maintain_statutory_books_digital_print" class="form-control">
                                    <option value="">Select Digital & Print</option>
                                    <option <?php echo $CI->checkSelected('maintain_statutory_books_digital_print', @$result[9]->package_digital_print, $data = "Yes") ?> value="Yes">Yes</option>
                                    <option <?php echo $CI->checkSelected('maintain_statutory_books_digital_print', @$result[9]->package_digital_print, $data = "No") ?> value="No">No</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-2" style="border: 2px solid #FFF; margin-top: 17px">
                            <div class="form-group">
                                <select name="maintain_statutory_books_privacy" class="form-control">
                                    <option value="">Select Privacy</option>
                                    <option <?php echo $CI->checkSelected('maintain_statutory_books_privacy', @$result[9]->package_privacy, $data = "Yes") ?> value="Yes">Yes</option>
                                    <option <?php echo $CI->checkSelected('maintain_statutory_books_privacy', @$result[9]->package_privacy, $data = "No") ?> value="No">No</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-2" style="border: 2px solid #FFF; margin-top: 17px">
                            <div class="form-group">
                                <select name="maintain_statutory_books_fully_inclusive" class="form-control">
                                    <option value="">Select Fully Inclusive</option>
                                    <option <?php echo $CI->checkSelected('maintain_statutory_books_fully_inclusive', @$result[9]->package_fully_inclusive, $data = "Yes") ?> value="Yes">Yes</option>
                                    <option <?php echo $CI->checkSelected('maintain_statutory_books_fully_inclusive', @$result[9]->package_fully_inclusive, $data = "No") ?> value="No">No</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-2" style="border: 2px solid #FFF; margin-top: 17px">
                            <div class="form-group">
                                <select name="maintain_statutory_books_international" class="form-control">
                                    <option value="">Select International</option>
                                    <option <?php echo $CI->checkSelected('maintain_statutory_books_international', @$result[9]->package_international, $data = "Yes") ?> value="Yes">Yes</option>
                                    <option <?php echo $CI->checkSelected('maintain_statutory_books_international', @$result[9]->package_international, $data = "No") ?> value="No">No</option>
                                </select>
                            </div>
                        </div>

                    </div>

                    <div class="col-md-12" style="margin-bottom: 10px;">

                        <div class="col-md-2" style="background: #368ca3; border: 2px solid #FFF; height: 68px; display : flex; align-items : center; ">
                            <p style="color: white; font-size: 14px; text-align: left; font-weight: bold">Free support for the life of your company</p>
                        </div>

                        <div class="col-md-2" style="vertical-align: middle; border: 2px solid #FFF; margin-top: 17px">
                            <div class="form-group">
                                <select name="free_support_for_the_life_of_your_company_digital" class="form-control">
                                    <option value="">Select Digital</option>
                                    <option <?php echo $CI->checkSelected('free_support_for_the_life_of_your_company_digital', @$result[10]->package_digital, $data = "Yes") ?> value="Yes">Yes</option>
                                    <option <?php echo $CI->checkSelected('free_support_for_the_life_of_your_company_digital', @$result[10]->package_digital, $data = "No") ?> value="No">No</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-2" style="border: 2px solid #FFF; margin-top: 17px">
                            <div class="form-group">
                                <select name="free_support_for_the_life_of_your_company_digital_print" class="form-control">
                                    <option value="">Select Digital & Print</option>
                                    <option <?php echo $CI->checkSelected('free_support_for_the_life_of_your_company_digital_print', @$result[10]->package_digital_print, $data = "Yes") ?> value="Yes">Yes</option>
                                    <option <?php echo $CI->checkSelected('free_support_for_the_life_of_your_company_digital_print', @$result[10]->package_digital_print, $data = "No") ?> value="No">No</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-2" style="border: 2px solid #FFF; margin-top: 17px">
                            <div class="form-group">
                                <select name="free_support_for_the_life_of_your_company_privacy" class="form-control">
                                    <option value="">Select Privacy</option>
                                    <option <?php echo $CI->checkSelected('free_support_for_the_life_of_your_company_privacy', @$result[10]->package_privacy, $data = "Yes") ?> value="Yes">Yes</option>
                                    <option <?php echo $CI->checkSelected('free_support_for_the_life_of_your_company_privacy', @$result[10]->package_privacy, $data = "No") ?> value="No">No</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-2" style="border: 2px solid #FFF; margin-top: 17px">
                            <div class="form-group">
                                <select name="free_support_for_the_life_of_your_company_fully_inclusive" class="form-control">
                                    <option value="">Select Fully Inclusive</option>
                                    <option <?php echo $CI->checkSelected('free_support_for_the_life_of_your_company_fully_inclusive', @$result[10]->package_fully_inclusive, $data = "Yes") ?> value="Yes">Yes</option>
                                    <option <?php echo $CI->checkSelected('free_support_for_the_life_of_your_company_fully_inclusive', @$result[10]->package_fully_inclusive, $data = "No") ?> value="No">No</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-2" style="border: 2px solid #FFF; margin-top: 17px">
                            <div class="form-group">
                                <select name="free_support_for_the_life_of_your_company_international" class="form-control">
                                    <option value="">Select International</option>
                                    <option <?php echo $CI->checkSelected('free_support_for_the_life_of_your_company_international', @$result[10]->package_international, $data = "Yes") ?> value="Yes">Yes</option>
                                    <option <?php echo $CI->checkSelected('free_support_for_the_life_of_your_company_international', @$result[10]->package_international, $data = "No") ?> value="No">No</option>
                                </select>
                            </div>
                        </div>

                    </div>

                    <div class="col-md-12" style="margin-bottom: 10px;">

                        <div class="col-md-2" style="background: #368ca3; border: 2px solid #FFF; height: 68px; display : flex; align-items : center; ">
                            <p style="color: white; font-size: 14px; text-align: left; font-weight: bold">Email copy of Certificate of Incorporation</p>
                        </div>

                        <div class="col-md-2" style="vertical-align: middle; border: 2px solid #FFF; margin-top: 17px">
                            <div class="form-group">
                                <select name="certificate_of_incorporation_digital" class="form-control">
                                    <option value="">Select Digital</option>
                                    <option <?php echo $CI->checkSelected('certificate_of_incorporation_digital', @$result[11]->package_digital, $data = "Yes") ?> value="Yes">Yes</option>
                                    <option <?php echo $CI->checkSelected('certificate_of_incorporation_digital', @$result[11]->package_digital, $data = "No") ?> value="No">No</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-2" style="border: 2px solid #FFF; margin-top: 17px">
                            <div class="form-group">
                                <select name="certificate_of_incorporation_digital_print" class="form-control">
                                    <option value="">Select Digital & Print</option>
                                    <option <?php echo $CI->checkSelected('certificate_of_incorporation_digital_print', @$result[11]->package_digital_print, $data = "Yes") ?> value="Yes">Yes</option>
                                    <option <?php echo $CI->checkSelected('certificate_of_incorporation_digital_print', @$result[11]->package_digital_print, $data = "No") ?> value="No">No</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-2" style="border: 2px solid #FFF; margin-top: 17px">
                            <div class="form-group">
                                <select name="certificate_of_incorporation_privacy" class="form-control">
                                    <option value="">Select Privacy</option>
                                    <option <?php echo $CI->checkSelected('certificate_of_incorporation_privacy', @$result[11]->package_privacy, $data = "Yes") ?> value="Yes">Yes</option>
                                    <option <?php echo $CI->checkSelected('certificate_of_incorporation_privacy', @$result[11]->package_privacy, $data = "No") ?> value="No">No</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-2" style="border: 2px solid #FFF; margin-top: 17px">
                            <div class="form-group">
                                <select name="certificate_of_incorporation_fully_inclusive" class="form-control">
                                    <option value="">Select Fully Inclusive</option>
                                    <option <?php echo $CI->checkSelected('certificate_of_incorporation_fully_inclusive', @$result[11]->package_fully_inclusive, $data = "Yes") ?> value="Yes">Yes</option>
                                    <option <?php echo $CI->checkSelected('certificate_of_incorporation_fully_inclusive', @$result[11]->package_fully_inclusive, $data = "No") ?> value="No">No</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-2" style="border: 2px solid #FFF; margin-top: 17px">
                            <div class="form-group">
                                <select name="certificate_of_incorporation_international" class="form-control">
                                    <option value="">Select International</option>
                                    <option <?php echo $CI->checkSelected('certificate_of_incorporation_international', @$result[11]->package_international, $data = "Yes") ?> value="Yes">Yes</option>
                                    <option <?php echo $CI->checkSelected('certificate_of_incorporation_international', @$result[11]->package_international, $data = "No") ?> value="No">No</option>
                                </select>
                            </div>
                        </div>

                    </div>

                    <div class="col-md-12" style="margin-bottom: 10px;">

                        <div class="col-md-2" style="background: #368ca3; border: 2px solid #FFF; height: 68px; display : flex; align-items : center; ">
                            <p style="color: white; font-size: 14px; text-align: left; font-weight: bold">Email copy of Memorandum & Articles of Association</p>
                        </div>

                        <div class="col-md-2" style="vertical-align: middle; border: 2px solid #FFF; margin-top: 17px">
                            <div class="form-group">
                                <select name="memorandum_articles_of_association_digital" class="form-control">
                                    <option value="">Select Digital</option>
                                    <option <?php echo $CI->checkSelected('memorandum_articles_of_association_digital', @$result[12]->package_digital, $data = "Yes") ?> value="Yes">Yes</option>
                                    <option <?php echo $CI->checkSelected('memorandum_articles_of_association_digital', @$result[12]->package_digital, $data = "No") ?> value="No">No</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-2" style="border: 2px solid #FFF; margin-top: 17px">
                            <div class="form-group">
                                <select name="memorandum_articles_of_association_digital_print" class="form-control">
                                    <option value="">Select Digital & Print</option>
                                    <option <?php echo $CI->checkSelected('memorandum_articles_of_association_digital_print', @$result[12]->package_digital_print, $data = "Yes") ?> value="Yes">Yes</option>
                                    <option <?php echo $CI->checkSelected('memorandum_articles_of_association_digital_print', @$result[12]->package_digital_print, $data = "No") ?> value="No">No</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-2" style="border: 2px solid #FFF; margin-top: 17px">
                            <div class="form-group">
                                <select name="memorandum_articles_of_association_privacy" class="form-control">
                                    <option value="">Select Privacy</option>
                                    <option <?php echo $CI->checkSelected('memorandum_articles_of_association_privacy', @$result[12]->package_privacy, $data = "Yes") ?> value="Yes">Yes</option>
                                    <option <?php echo $CI->checkSelected('memorandum_articles_of_association_privacy', @$result[12]->package_privacy, $data = "No") ?> value="No">No</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-2" style="border: 2px solid #FFF; margin-top: 17px">
                            <div class="form-group">
                                <select name="memorandum_articles_of_association_fully_inclusive" class="form-control">
                                    <option value="">Select Fully Inclusive</option>
                                    <option <?php echo $CI->checkSelected('memorandum_articles_of_association_fully_inclusive', @$result[12]->package_fully_inclusive, $data = "Yes") ?> value="Yes">Yes</option>
                                    <option <?php echo $CI->checkSelected('memorandum_articles_of_association_fully_inclusive', @$result[12]->package_fully_inclusive, $data = "No") ?> value="No">No</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-2" style="border: 2px solid #FFF; margin-top: 17px">
                            <div class="form-group">
                                <select name="memorandum_articles_of_association_international" class="form-control">
                                    <option value="">Select International</option>
                                    <option <?php echo $CI->checkSelected('memorandum_articles_of_association_international', @$result[12]->package_international, $data = "Yes") ?> value="Yes">Yes</option>
                                    <option <?php echo $CI->checkSelected('memorandum_articles_of_association_international', @$result[12]->package_international, $data = "No") ?> value="No">No</option>
                                </select>
                            </div>
                        </div>

                    </div>

                    <div class="col-md-12" style="margin-bottom: 10px;">

                        <div class="col-md-2" style="background: #368ca3; border: 2px solid #FFF; height: 68px; display : flex; align-items : center; ">
                            <p style="color: white; font-size: 14px; text-align: left; font-weight: bold">Email copy of Share Certificate</p>
                        </div>

                        <div class="col-md-2" style="vertical-align: middle; border: 2px solid #FFF; margin-top: 17px">
                            <div class="form-group">
                                <select name="share_certificate_digital" class="form-control">
                                    <option value="">Select Digital</option>
                                    <option <?php echo $CI->checkSelected('share_certificate_digital', @$result[13]->package_digital, $data = "Yes") ?> value="Yes">Yes</option>
                                    <option <?php echo $CI->checkSelected('share_certificate_digital', @$result[13]->package_digital, $data = "No") ?> value="No">No</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-2" style="border: 2px solid #FFF; margin-top: 17px">
                            <div class="form-group">
                                <select name="share_certificate_digital_print" class="form-control">
                                    <option value="">Select Digital & Print</option>
                                    <option <?php echo $CI->checkSelected('share_certificate_digital_print', @$result[13]->package_digital_print, $data = "Yes") ?> value="Yes">Yes</option>
                                    <option <?php echo $CI->checkSelected('share_certificate_digital_print', @$result[13]->package_digital_print, $data = "No") ?> value="No">No</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-2" style="border: 2px solid #FFF; margin-top: 17px">
                            <div class="form-group">
                                <select name="share_certificate_privacy" class="form-control">
                                    <option value="">Select Privacy</option>
                                    <option <?php echo $CI->checkSelected('share_certificate_privacy', @$result[13]->package_privacy, $data = "Yes") ?> value="Yes">Yes</option>
                                    <option <?php echo $CI->checkSelected('share_certificate_privacy', @$result[13]->package_privacy, $data = "No") ?> value="No">No</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-2" style="border: 2px solid #FFF; margin-top: 17px">
                            <div class="form-group">
                                <select name="share_certificate_fully_inclusive" class="form-control">
                                    <option value="">Select Fully Inclusive</option>
                                    <option <?php echo $CI->checkSelected('share_certificate_fully_inclusive', @$result[13]->package_fully_inclusive, $data = "Yes") ?> value="Yes">Yes</option>
                                    <option <?php echo $CI->checkSelected('share_certificate_fully_inclusive', @$result[13]->package_fully_inclusive, $data = "No") ?> value="No">No</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-2" style="border: 2px solid #FFF; margin-top: 17px">
                            <div class="form-group">
                                <select name="share_certificate_international" class="form-control">
                                    <option value="">Select International</option>
                                    <option <?php echo $CI->checkSelected('share_certificate_international', @$result[13]->package_international, $data = "Yes") ?> value="Yes">Yes</option>
                                    <option <?php echo $CI->checkSelected('share_certificate_international', @$result[13]->package_international, $data = "No") ?> value="No">No</option>
                                </select>
                            </div>
                        </div>

                    </div>

                    <div class="col-md-12" style="margin-bottom: 10px;">

                        <div class="col-md-2" style="background: #368ca3; border: 2px solid #FFF; height: 68px; display : flex; align-items : center; ">
                            <p style="color: white; font-size: 14px; text-align: left; font-weight: bold">Email copy of Company Register with first entries</p>
                        </div>

                        <div class="col-md-2" style="vertical-align: middle; border: 2px solid #FFF; margin-top: 17px">
                            <div class="form-group">
                                <select name="company_register_entries_digital" class="form-control">
                                    <option value="">Select Digital</option>
                                    <option <?php echo $CI->checkSelected('company_register_entries_digital', @$result[14]->package_digital, $data = "Yes") ?> value="Yes">Yes</option>
                                    <option <?php echo $CI->checkSelected('company_register_entries_digital', @$result[14]->package_digital, $data = "No") ?> value="No">No</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-2" style="border: 2px solid #FFF; margin-top: 17px">
                            <div class="form-group">
                                <select name="company_register_entries_digital_print" class="form-control">
                                    <option value="">Select Digital & Print</option>
                                    <option <?php echo $CI->checkSelected('company_register_entries_digital_print', @$result[14]->package_digital_print, $data = "Yes") ?> value="Yes">Yes</option>
                                    <option <?php echo $CI->checkSelected('company_register_entries_digital_print', @$result[14]->package_digital_print, $data = "No") ?> value="No">No</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-2" style="border: 2px solid #FFF; margin-top: 17px">
                            <div class="form-group">
                                <select name="company_register_entries_privacy" class="form-control">
                                    <option value="">Select Privacy</option>
                                    <option <?php echo $CI->checkSelected('company_register_entries_privacy', @$result[14]->package_privacy, $data = "Yes") ?> value="Yes">Yes</option>
                                    <option <?php echo $CI->checkSelected('company_register_entries_privacy', @$result[14]->package_privacy, $data = "No") ?> value="No">No</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-2" style="border: 2px solid #FFF; margin-top: 17px">
                            <div class="form-group">
                                <select name="company_register_entries_fully_inclusive" class="form-control">
                                    <option value="">Select Fully Inclusive</option>
                                    <option <?php echo $CI->checkSelected('company_register_entries_fully_inclusive', @$result[14]->package_fully_inclusive, $data = "Yes") ?> value="Yes">Yes</option>
                                    <option <?php echo $CI->checkSelected('company_register_entries_fully_inclusive', @$result[14]->package_fully_inclusive, $data = "No") ?> value="No">No</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-2" style="border: 2px solid #FFF; margin-top: 17px">
                            <div class="form-group">
                                <select name="company_register_entries_international" class="form-control">
                                    <option value="">Select International</option>
                                    <option <?php echo $CI->checkSelected('company_register_entries_international', @$result[14]->package_international, $data = "Yes") ?> value="Yes">Yes</option>
                                    <option <?php echo $CI->checkSelected('company_register_entries_international', @$result[14]->package_international, $data = "No") ?> value="No">No</option>
                                </select>
                            </div>
                        </div>

                    </div>

                    <div class="col-md-12" style="margin-bottom: 10px;">

                        <div class="col-md-2" style="background: #368ca3; border: 2px solid #FFF; height: 68px; display : flex; align-items : center; ">
                            <p style="color: white; font-size: 14px; text-align: left; font-weight: bold">HMRC Registration for Corporation Tax</p>
                        </div>

                        <div class="col-md-2" style="vertical-align: middle; border: 2px solid #FFF; margin-top: 17px">
                            <div class="form-group">
                                <select name="hmrc_registration_digital" class="form-control">
                                    <option value="">Select Digital</option>
                                    <option <?php echo $CI->checkSelected('hmrc_registration_digital', @$result[15]->package_digital, $data = "Yes") ?> value="Yes">Yes</option>
                                    <option <?php echo $CI->checkSelected('hmrc_registration_digital', @$result[15]->package_digital, $data = "No") ?> value="No">No</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-2" style="border: 2px solid #FFF; margin-top: 17px">
                            <div class="form-group">
                                <select name="hmrc_registration_digital_print" class="form-control">
                                    <option value="">Select Digital & Print</option>
                                    <option <?php echo $CI->checkSelected('hmrc_registration_digital_print', @$result[15]->package_digital_print, $data = "Yes") ?> value="Yes">Yes</option>
                                    <option <?php echo $CI->checkSelected('hmrc_registration_digital_print', @$result[15]->package_digital_print, $data = "No") ?> value="No">No</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-2" style="border: 2px solid #FFF; margin-top: 17px">
                            <div class="form-group">
                                <select name="hmrc_registration_privacy" class="form-control">
                                    <option value="">Select Privacy</option>
                                    <option <?php echo $CI->checkSelected('hmrc_registration_privacy', @$result[15]->package_privacy, $data = "Yes") ?> value="Yes">Yes</option>
                                    <option <?php echo $CI->checkSelected('hmrc_registration_privacy', @$result[15]->package_privacy, $data = "No") ?> value="No">No</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-2" style="border: 2px solid #FFF; margin-top: 17px">
                            <div class="form-group">
                                <select name="hmrc_registration_fully_inclusive" class="form-control">
                                    <option value="">Select Fully Inclusive</option>
                                    <option <?php echo $CI->checkSelected('hmrc_registration_fully_inclusive', @$result[15]->package_fully_inclusive, $data = "Yes") ?> value="Yes">Yes</option>
                                    <option <?php echo $CI->checkSelected('hmrc_registration_fully_inclusive', @$result[15]->package_fully_inclusive, $data = "No") ?> value="No">No</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-2" style="border: 2px solid #FFF; margin-top: 17px">
                            <div class="form-group">
                                <select name="hmrc_registration_international" class="form-control">
                                    <option value="">Select International</option>
                                    <option <?php echo $CI->checkSelected('hmrc_registration_international', @$result[15]->package_international, $data = "Yes") ?> value="Yes">Yes</option>
                                    <option <?php echo $CI->checkSelected('hmrc_registration_international', @$result[15]->package_international, $data = "No") ?> value="No">No</option>
                                </select>
                            </div>
                        </div>

                    </div>

                    <div class="col-md-12" style="margin-bottom: 10px;">

                        <div class="col-md-2" style="background: #368ca3; border: 2px solid #FFF; height: 68px; display : flex; align-items : center; ">
                            <p style="color: white; font-size: 14px; text-align: left; font-weight: bold">Web Authentication Code</p>
                        </div>

                        <div class="col-md-2" style="vertical-align: middle; border: 2px solid #FFF; margin-top: 17px">

                            <div class="form-group">

                                <select name="web_authentication_code_digital" class="form-control">
                                    <option value="">Select Digital</option>
                                    <option <?php echo $CI->checkSelected('web_authentication_code_digital', @$result[16]->package_digital, $data = "Yes") ?> value="Yes">Yes</option>
                                    <option <?php echo $CI->checkSelected('web_authentication_code_digital', @$result[16]->package_digital, $data = "No") ?> value="No">No</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-2" style="border: 2px solid #FFF; margin-top: 17px">
                            <div class="form-group">
                                <select name="web_authentication_code_digital_print" class="form-control">
                                    <option value="">Select Digital & Print</option>
                                    <option <?php echo $CI->checkSelected('web_authentication_code_digital_print', @$result[16]->package_digital_print, $data = "Yes") ?> value="Yes">Yes</option>
                                    <option <?php echo $CI->checkSelected('web_authentication_code_digital_print', @$result[16]->package_digital_print, $data = "No") ?> value="No">No</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-2" style="border: 2px solid #FFF; margin-top: 17px">
                            <div class="form-group">
                                <select name="web_authentication_code_privacy" class="form-control">
                                    <option value="">Select Privacy</option>
                                    <option <?php echo $CI->checkSelected('web_authentication_code_privacy', @$result[16]->package_privacy, $data = "Yes") ?> value="Yes">Yes</option>
                                    <option <?php echo $CI->checkSelected('web_authentication_code_privacy', @$result[16]->package_privacy, $data = "No") ?> value="No">No</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-2" style="border: 2px solid #FFF; margin-top: 17px">
                            <div class="form-group">
                                <select name="web_authentication_code_fully_inclusive" class="form-control">
                                    <option value="">Select Fully Inclusive</option>
                                    <option <?php echo $CI->checkSelected('web_authentication_code_fully_inclusive', @$result[16]->package_fully_inclusive, $data = "Yes") ?> value="Yes">Yes</option>
                                    <option <?php echo $CI->checkSelected('web_authentication_code_fully_inclusive', @$result[16]->package_fully_inclusive, $data = "No") ?> value="No">No</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-2" style="border: 2px solid #FFF; margin-top: 17px">
                            <div class="form-group">
                                <select name="web_authentication_code_international" class="form-control">
                                    <option value="">Select International</option>
                                    <option <?php echo $CI->checkSelected('web_authentication_code_international', @$result[16]->package_international, $data = "Yes") ?> value="Yes">Yes</option>
                                    <option <?php echo $CI->checkSelected('web_authentication_code_international', @$result[16]->package_international, $data = "No") ?> value="No">No</option>
                                </select>
                            </div>
                        </div>

                    </div>

                    <div class="col-md-12" style="margin-bottom: 10px;">

                        <div class="col-md-2" style="background: #368ca3; border: 2px solid #FFF; height: 68px; display : flex; align-items : center; ">
                            <p style="color: white; font-size: 14px; text-align: left; font-weight: bold">Fully compliant with AML and KYC regulations</p>
                        </div>

                        <div class="col-md-2" style="vertical-align: middle; border: 2px solid #FFF; margin-top: 17px">
                            <div class="form-group">
                                <select name="aml_and_kyc_regulations_digital" class="form-control">
                                    <option value="">Select Digital</option>
                                    <option <?php echo $CI->checkSelected('aml_and_kyc_regulations_digital', @$result[17]->package_digital, $data = "Yes") ?> value="Yes">Yes</option>
                                    <option <?php echo $CI->checkSelected('aml_and_kyc_regulations_digital', @$result[17]->package_digital, $data = "No") ?> value="No">No</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-2" style="border: 2px solid #FFF; margin-top: 17px">
                            <div class="form-group">
                                <select name="aml_and_kyc_regulations_digital_print" class="form-control">
                                    <option value="">Select Digital & Print</option>
                                    <option <?php echo $CI->checkSelected('aml_and_kyc_regulations_digital_print', @$result[17]->package_digital_print, $data = "Yes") ?> value="Yes">Yes</option>
                                    <option <?php echo $CI->checkSelected('aml_and_kyc_regulations_digital_print', @$result[17]->package_digital_print, $data = "No") ?> value="No">No</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-2" style="border: 2px solid #FFF; margin-top: 17px">
                            <div class="form-group">
                                <select name="aml_and_kyc_regulations_privacy" class="form-control">
                                    <option value="">Select Privacy</option>
                                    <option <?php echo $CI->checkSelected('aml_and_kyc_regulations_privacy', @$result[17]->package_privacy, $data = "Yes") ?> value="Yes">Yes</option>
                                    <option <?php echo $CI->checkSelected('aml_and_kyc_regulations_privacy', @$result[17]->package_privacy, $data = "No") ?> value="No">No</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-2" style="border: 2px solid #FFF; margin-top: 17px">
                            <div class="form-group">
                                <select name="aml_and_kyc_regulations_fully_inclusive" class="form-control">
                                    <option value="">Select Fully Inclusive</option>
                                    <option <?php echo $CI->checkSelected('aml_and_kyc_regulations_fully_inclusive', @$result[17]->package_fully_inclusive, $data = "Yes") ?> value="Yes">Yes</option>
                                    <option <?php echo $CI->checkSelected('aml_and_kyc_regulations_fully_inclusive', @$result[17]->package_fully_inclusive, $data = "No") ?> value="No">No</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-2" style="border: 2px solid #FFF; margin-top: 17px">
                            <div class="form-group">
                                <select name="aml_and_kyc_regulations_international" class="form-control">
                                    <option value="">Select International</option>
                                    <option <?php echo $CI->checkSelected('aml_and_kyc_regulations_international', @$result[17]->package_international, $data = "Yes") ?> value="Yes">Yes</option>
                                    <option <?php echo $CI->checkSelected('aml_and_kyc_regulations_international', @$result[17]->package_international, $data = "No") ?> value="No">No</option>
                                </select>
                            </div>
                        </div>

                    </div>

                    <div class="col-md-12" style="margin-bottom: 10px;">

                        <div class="col-md-2" style="background: #368ca3; border: 2px solid #FFF; height: 68px; display : flex; align-items : center; ">
                            <p style="color: white; font-size: 14px; text-align: left; font-weight: bold">Printed Certificate of Incorporation</p>
                        </div>

                        <div class="col-md-2" style="vertical-align: middle; border: 2px solid #FFF; margin-top: 17px">
                            <div class="form-group">
                                <select name="printed_certificate_of_incorporation_digital" class="form-control">
                                    <option value="">Select Digital</option>
                                    <option <?php echo $CI->checkSelected('printed_certificate_of_incorporation_digital', @$result[18]->package_digital, $data = "Yes") ?> value="Yes">Yes</option>
                                    <option <?php echo $CI->checkSelected('printed_certificate_of_incorporation_digital', @$result[18]->package_digital, $data = "No") ?> value="No">No</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-2" style="border: 2px solid #FFF; margin-top: 17px">
                            <div class="form-group">
                                <select name="printed_certificate_of_incorporation_digital_print" class="form-control">
                                    <option value="">Select Digital & Print</option>
                                    <option <?php echo $CI->checkSelected('printed_certificate_of_incorporation_digital_print', @$result[18]->package_digital_print, $data = "Yes") ?> value="Yes">Yes</option>
                                    <option <?php echo $CI->checkSelected('printed_certificate_of_incorporation_digital_print', @$result[18]->package_digital_print, $data = "No") ?> value="No">No</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-2" style="border: 2px solid #FFF; margin-top: 17px">
                            <div class="form-group">
                                <select name="printed_certificate_of_incorporation_privacy" class="form-control">
                                    <option value="">Select Privacy</option>
                                    <option <?php echo $CI->checkSelected('printed_certificate_of_incorporation_privacy', @$result[18]->package_privacy, $data = "Yes") ?> value="Yes">Yes</option>
                                    <option <?php echo $CI->checkSelected('printed_certificate_of_incorporation_privacy', @$result[18]->package_privacy, $data = "No") ?> value="No">No</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-2" style="border: 2px solid #FFF; margin-top: 17px">
                            <div class="form-group">
                                <select name="printed_certificate_of_incorporation_fully_inclusive" class="form-control">
                                    <option value="">Select Fully Inclusive</option>
                                    <option <?php echo $CI->checkSelected('printed_certificate_of_incorporation_fully_inclusive', @$result[18]->package_fully_inclusive, $data = "Yes") ?> value="Yes">Yes</option>
                                    <option <?php echo $CI->checkSelected('printed_certificate_of_incorporation_fully_inclusive', @$result[18]->package_fully_inclusive, $data = "No") ?> value="No">No</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-2" style="border: 2px solid #FFF; margin-top: 17px">
                            <div class="form-group">
                                <select name="printed_certificate_of_incorporation_international" class="form-control">
                                    <option value="">Select International</option>
                                    <option <?php echo $CI->checkSelected('printed_certificate_of_incorporation_international', @$result[18]->package_international, $data = "Yes") ?> value="Yes">Yes</option>
                                    <option <?php echo $CI->checkSelected('printed_certificate_of_incorporation_international', @$result[18]->package_international, $data = "No") ?> value="No">No</option>
                                </select>
                            </div>
                        </div>

                    </div>

                    <div class="col-md-12" style="margin-bottom: 10px;">

                        <div class="col-md-2" style="background: #368ca3; border: 2px solid #FFF; height: 68px; display : flex; align-items : center; ">
                            <p style="color: white; font-size: 14px; text-align: left; font-weight: bold">Printed Share Certificates</p>
                        </div>

                        <div class="col-md-2" style="vertical-align: middle; border: 2px solid #FFF; margin-top: 17px">

                            <div class="form-group">

                                <select name="printed_share_certificates_digital" class="form-control">
                                    <option value="">Select Digital</option>
                                    <option <?php echo $CI->checkSelected('printed_share_certificates_digital', @$result[19]->package_digital, $data = "Yes") ?> value="Yes">Yes</option>
                                    <option <?php echo $CI->checkSelected('printed_share_certificates_digital', @$result[19]->package_digital, $data = "No") ?> value="No">No</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-2" style="border: 2px solid #FFF; margin-top: 17px">
                            <div class="form-group">
                                <select name="printed_share_certificates_digital_print" class="form-control">
                                    <option value="">Select Digital & Print</option>
                                    <option <?php echo $CI->checkSelected('printed_share_certificates_digital_print', @$result[19]->package_digital_print, $data = "Yes") ?> value="Yes">Yes</option>
                                    <option <?php echo $CI->checkSelected('printed_share_certificates_digital_print', @$result[19]->package_digital_print, $data = "No") ?> value="No">No</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-2" style="border: 2px solid #FFF; margin-top: 17px">
                            <div class="form-group">
                                <select name="printed_share_certificates_privacy" class="form-control">
                                    <option value="">Select Privacy</option>
                                    <option <?php echo $CI->checkSelected('printed_share_certificates_privacy', @$result[19]->package_privacy, $data = "Yes") ?> value="Yes">Yes</option>
                                    <option <?php echo $CI->checkSelected('printed_share_certificates_privacy', @$result[19]->package_privacy, $data = "No") ?> value="No">No</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-2" style="border: 2px solid #FFF; margin-top: 17px">
                            <div class="form-group">
                                <select name="printed_share_certificates_fully_inclusive" class="form-control">
                                    <option value="">Select Fully Inclusive</option>
                                    <option <?php echo $CI->checkSelected('printed_share_certificates_fully_inclusive', @$result[19]->package_fully_inclusive, $data = "Yes") ?> value="Yes">Yes</option>
                                    <option <?php echo $CI->checkSelected('printed_share_certificates_fully_inclusive', @$result[19]->package_fully_inclusive, $data = "No") ?> value="No">No</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-2" style="border: 2px solid #FFF; margin-top: 17px">
                            <div class="form-group">
                                <select name="printed_share_certificates_international" class="form-control">
                                    <option value="">Select International</option>
                                    <option <?php echo $CI->checkSelected('printed_share_certificates_international', @$result[19]->package_international, $data = "Yes") ?> value="Yes">Yes</option>
                                    <option <?php echo $CI->checkSelected('printed_share_certificates_international', @$result[19]->package_international, $data = "No") ?> value="No">No</option>
                                </select>
                            </div>
                        </div>


                    </div>

                    <div class="col-md-12" style="margin-bottom: 10px;">

                        <div class="col-md-2" style="background: #368ca3; border: 2px solid #FFF; height: 68px; display : flex; align-items : center; ">
                            <p style="color: white; font-size: 14px; text-align: left; font-weight: bold">Registered office services City Road, London EC1</p>
                        </div>

                        <div class="col-md-2" style="vertical-align: middle; border: 2px solid #FFF; margin-top: 17px">

                            <div class="form-group">

                                <select name="registered_office_digital" class="form-control">
                                    <option value="">Select Digital</option>
                                    <option <?php echo $CI->checkSelected('registered_office_digital', @$result[20]->package_digital, $data = "Yes") ?> value="Yes">Yes</option>
                                    <option <?php echo $CI->checkSelected('registered_office_digital', @$result[20]->package_digital, $data = "No") ?> value="No">No</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-2" style="border: 2px solid #FFF; margin-top: 17px">
                            <div class="form-group">
                                <select name="registered_office_digital_print" class="form-control">
                                    <option value="">Select Digital & Print</option>
                                    <option <?php echo $CI->checkSelected('registered_office_digital_print', @$result[20]->package_digital_print, $data = "Yes") ?> value="Yes">Yes</option>
                                    <option <?php echo $CI->checkSelected('registered_office_digital_print', @$result[20]->package_digital_print, $data = "No") ?> value="No">No</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-2" style="border: 2px solid #FFF; margin-top: 17px">
                            <div class="form-group">
                                <select name="registered_office_privacy" class="form-control">
                                    <option value="">Select Privacy</option>
                                    <option <?php echo $CI->checkSelected('registered_office_privacy', @$result[20]->package_privacy, $data = "Yes") ?> value="Yes">Yes</option>
                                    <option <?php echo $CI->checkSelected('registered_office_privacy', @$result[20]->package_privacy, $data = "No") ?> value="No">No</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-2" style="border: 2px solid #FFF; margin-top: 17px">
                            <div class="form-group">
                                <select name="registered_office_fully_inclusive" class="form-control">
                                    <option value="">Select Fully Inclusive</option>
                                    <option <?php echo $CI->checkSelected('registered_office_fully_inclusive', @$result[20]->package_fully_inclusive, $data = "Yes") ?> value="Yes">Yes</option>
                                    <option <?php echo $CI->checkSelected('registered_office_fully_inclusive', @$result[20]->package_fully_inclusive, $data = "No") ?> value="No">No</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-2" style="border: 2px solid #FFF; margin-top: 17px">
                            <div class="form-group">
                                <select name="registered_office_international" class="form-control">
                                    <option value="">Select International</option>
                                    <option <?php echo $CI->checkSelected('registered_office_international', @$result[20]->package_international, $data = "Yes") ?> value="Yes">Yes</option>
                                    <option <?php echo $CI->checkSelected('registered_office_international', @$result[20]->package_international, $data = "No") ?> value="No">No</option>
                                </select>
                            </div>
                        </div>


                    </div>

                    <div class="col-md-12" style="margin-bottom: 10px;">

                        <div class="col-md-2" style="background: #368ca3; border: 2px solid #FFF; height: 68px; display : flex; align-items : center; ">
                            <p style="color: white; font-size: 14px; text-align: left; font-weight: bold">Directors service address City Road, London EC1</p>
                        </div>

                        <div class="col-md-2" style="vertical-align: middle; border: 2px solid #FFF; margin-top: 17px">

                            <div class="form-group">

                                <select name="directors_service_digital" class="form-control">
                                    <option value="">Select Digital</option>
                                    <option <?php echo $CI->checkSelected('directors_service_digital', @$result[21]->package_digital, $data = "Yes") ?> value="Yes">Yes</option>
                                    <option <?php echo $CI->checkSelected('directors_service_digital', @$result[21]->package_digital, $data = "No") ?> value="No">No</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-2" style="border: 2px solid #FFF; margin-top: 17px">
                            <div class="form-group">
                                <select name="directors_service_digital_print" class="form-control">
                                    <option value="">Select Digital & Print</option>
                                    <option <?php echo $CI->checkSelected('directors_service_digital_print', @$result[21]->package_digital_print, $data = "Yes") ?> value="Yes">Yes</option>
                                    <option <?php echo $CI->checkSelected('directors_service_digital_print', @$result[21]->package_digital_print, $data = "No") ?> value="No">No</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-2" style="border: 2px solid #FFF; margin-top: 17px">
                            <div class="form-group">
                                <select name="directors_service_privacy" class="form-control">
                                    <option value="">Select Privacy</option>
                                    <option <?php echo $CI->checkSelected('directors_service_privacy', @$result[21]->package_privacy, $data = "Yes") ?> value="Yes">Yes</option>
                                    <option <?php echo $CI->checkSelected('directors_service_privacy', @$result[21]->package_privacy, $data = "No") ?> value="No">No</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-2" style="border: 2px solid #FFF; margin-top: 17px">
                            <div class="form-group">
                                <select name="directors_service_fully_inclusive" class="form-control">
                                    <option value="">Select Fully Inclusive</option>
                                    <option <?php echo $CI->checkSelected('directors_service_fully_inclusive', @$result[21]->package_fully_inclusive, $data = "Yes") ?> value="Yes">Yes</option>
                                    <option <?php echo $CI->checkSelected('directors_service_fully_inclusive', @$result[21]->package_fully_inclusive, $data = "No") ?> value="No">No</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-2" style="border: 2px solid #FFF; margin-top: 17px">
                            <div class="form-group">
                                <select name="directors_service_international" class="form-control">
                                    <option value="">Select International</option>
                                    <option <?php echo $CI->checkSelected('directors_service_international', @$result[21]->package_international, $data = "Yes") ?> value="Yes">Yes</option>
                                    <option <?php echo $CI->checkSelected('directors_service_international', @$result[21]->package_international, $data = "No") ?> value="No">No</option>
                                </select>
                            </div>
                        </div>

                    </div>

                    <div class="col-md-12" style="margin-bottom: 10px;">

                        <div class="col-md-2" style="background: #368ca3; border: 2px solid #FFF; height: 68px; display : flex; align-items : center; ">
                            <p style="color: white; font-size: 14px; text-align: left; font-weight: bold">Free .co.uk domain name</p>
                        </div>

                        <div class="col-md-2" style="vertical-align: middle; border: 2px solid #FFF; margin-top: 17px">

                            <div class="form-group">

                                <select name="free_domain_name_digital" class="form-control">
                                    <option value="">Select Digital</option>
                                    <option <?php echo $CI->checkSelected('free_domain_name_digital', @$result[22]->package_digital, $data = "Yes") ?> value="Yes">Yes</option>
                                    <option <?php echo $CI->checkSelected('free_domain_name_digital', @$result[22]->package_digital, $data = "No") ?> value="No">No</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-2" style="border: 2px solid #FFF; margin-top: 17px">
                            <div class="form-group">
                                <select name="free_domain_name_digital_print" class="form-control">
                                    <option value="">Select Digital & Print</option>
                                    <option <?php echo $CI->checkSelected('free_domain_name_digital_print', @$result[22]->package_digital_print, $data = "Yes") ?> value="Yes">Yes</option>
                                    <option <?php echo $CI->checkSelected('free_domain_name_digital_print', @$result[22]->package_digital_print, $data = "No") ?> value="No">No</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-2" style="border: 2px solid #FFF; margin-top: 17px">
                            <div class="form-group">
                                <select name="free_domain_name_privacy" class="form-control">
                                    <option value="">Select Privacy</option>
                                    <option <?php echo $CI->checkSelected('free_domain_name_privacy', @$result[23]->package_privacy, $data = "Yes") ?> value="Yes">Yes</option>
                                    <option <?php echo $CI->checkSelected('free_domain_name_privacy', @$result[23]->package_privacy, $data = "No") ?> value="No">No</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-2" style="border: 2px solid #FFF; margin-top: 17px">
                            <div class="form-group">
                                <select name="free_domain_name_fully_inclusive" class="form-control">
                                    <option value="">Select Fully Inclusive</option>
                                    <option <?php echo $CI->checkSelected('free_domain_name_fully_inclusive', @$result[23]->package_fully_inclusive, $data = "Yes") ?> value="Yes">Yes</option>
                                    <option <?php echo $CI->checkSelected('free_domain_name_fully_inclusive', @$result[23]->package_fully_inclusive, $data = "No") ?> value="No">No</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-2" style="border: 2px solid #FFF; margin-top: 17px">
                            <div class="form-group">
                                <select name="free_domain_name_international" class="form-control">
                                    <option value="">Select International</option>
                                    <option <?php echo $CI->checkSelected('free_domain_name_international', @$result[23]->package_international, $data = "Yes") ?> value="Yes">Yes</option>
                                    <option <?php echo $CI->checkSelected('free_domain_name_international', @$result[23]->package_international, $data = "No") ?> value="No">No</option>
                                </select>
                            </div>
                        </div>

                    </div>

                    <div class="col-md-12" style="margin-bottom: 10px;">

                        <div class="col-md-2" style="background: #368ca3; border: 2px solid #FFF; height: 68px; display : flex; align-items : center; ">
                            <p style="color: white; font-size: 14px; text-align: left; font-weight: bold">Virtual address mail forwarding service City Road, London EC1</p>
                        </div>

                        <div class="col-md-2" style="vertical-align: middle; border: 2px solid #FFF; margin-top: 17px">

                            <div class="form-group">

                                <select name="virtual_address_digital" class="form-control">
                                    <option value="">Select Digital</option>
                                    <option <?php echo $CI->checkSelected('virtual_address_digital', @$result[23]->package_digital, $data = "Yes") ?> value="Yes">Yes</option>
                                    <option <?php echo $CI->checkSelected('virtual_address_digital', @$result[23]->package_digital, $data = "No") ?> value="No">No</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-2" style="border: 2px solid #FFF; margin-top: 17px">
                            <div class="form-group">
                                <select name="virtual_address_digital_print" class="form-control">
                                    <option value="">Select Digital & Print</option>
                                    <option <?php echo $CI->checkSelected('virtual_address_digital_print', @$result[23]->package_digital_print, $data = "Yes") ?> value="Yes">Yes</option>
                                    <option <?php echo $CI->checkSelected('virtual_address_digital_print', @$result[23]->package_digital_print, $data = "No") ?> value="No">No</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-2" style="border: 2px solid #FFF; margin-top: 17px">
                            <div class="form-group">
                                <select name="virtual_address_privacy" class="form-control">
                                    <option value="">Select Privacy</option>
                                    <option <?php echo $CI->checkSelected('virtual_address_privacy', @$result[23]->package_privacy, $data = "Yes") ?> value="Yes">Yes</option>
                                    <option <?php echo $CI->checkSelected('virtual_address_privacy', @$result[23]->package_privacy, $data = "No") ?> value="No">No</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-2" style="border: 2px solid #FFF; margin-top: 17px">
                            <div class="form-group">
                                <select name="virtual_address_fully_inclusive" class="form-control">
                                    <option value="">Select Fully Inclusive</option>
                                    <option <?php echo $CI->checkSelected('virtual_address_fully_inclusive', @$result[23]->package_fully_inclusive, $data = "Yes") ?> value="Yes">Yes</option>
                                    <option <?php echo $CI->checkSelected('virtual_address_fully_inclusive', @$result[23]->package_fully_inclusive, $data = "No") ?> value="No">No</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-2" style="border: 2px solid #FFF; margin-top: 17px">
                            <div class="form-group">
                                <select name="virtual_address_international" class="form-control">
                                    <option value="">Select International</option>
                                    <option <?php echo $CI->checkSelected('virtual_address_international', @$result[23]->package_international, $data = "Yes") ?> value="Yes">Yes</option>
                                    <option <?php echo $CI->checkSelected('virtual_address_international', @$result[23]->package_international, $data = "No") ?> value="No">No</option>
                                </select>
                            </div>
                        </div>

                    </div>

                    <div class="col-md-12" style="margin-bottom: 10px;">

                        <div class="col-md-2" style="background: #368ca3; border: 2px solid #FFF; height: 68px; display : flex; align-items : center; ">
                            <p style="color: white; font-size: 14px; text-align: left; font-weight: bold">Free 4 Hour Meeting Room Use</p>
                        </div>

                        <div class="col-md-2" style="vertical-align: middle; border: 2px solid #FFF; margin-top: 17px">

                            <div class="form-group">
                                <select name="free_4_hour_meeting_room_use_digital" class="form-control">
                                    <option value="">Select Digital</option>
                                    <option <?php echo $CI->checkSelected('free_4_hour_meeting_room_use_digital', @$result[24]->package_digital, $data = "Yes") ?> value="Yes">Yes</option>
                                    <option <?php echo $CI->checkSelected('free_4_hour_meeting_room_use_digital', @$result[24]->package_digital, $data = "No") ?> value="No">No</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-2" style="border: 2px solid #FFF; margin-top: 17px">
                            <div class="form-group">
                                <select name="free_4_hour_meeting_room_use_digital_print" class="form-control">
                                    <option value="">Select Digital & Print</option>
                                    <option <?php echo $CI->checkSelected('free_4_hour_meeting_room_use_digital_print', @$result[24]->package_digital_print, $data = "Yes") ?> value="Yes">Yes</option>
                                    <option <?php echo $CI->checkSelected('free_4_hour_meeting_room_use_digital_print', @$result[24]->package_digital_print, $data = "No") ?> value="No">No</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-2" style="border: 2px solid #FFF; margin-top: 17px">
                            <div class="form-group">
                                <select name="free_4_hour_meeting_room_use_privacy" class="form-control">
                                    <option value="">Select Privacy</option>
                                    <option <?php echo $CI->checkSelected('free_4_hour_meeting_room_use_privacy', @$result[24]->package_privacy, $data = "Yes") ?> value="Yes">Yes</option>
                                    <option <?php echo $CI->checkSelected('free_4_hour_meeting_room_use_privacy', @$result[24]->package_privacy, $data = "No") ?> value="No">No</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-2" style="border: 2px solid #FFF; margin-top: 17px">
                            <div class="form-group">
                                <select name="free_4_hour_meeting_room_use_fully_inclusive" class="form-control">
                                    <option value="">Select Fully Inclusive</option>
                                    <option <?php echo $CI->checkSelected('free_4_hour_meeting_room_use_fully_inclusive', @$result[24]->package_fully_inclusive, $data = "Yes") ?> value="Yes">Yes</option>
                                    <option <?php echo $CI->checkSelected('free_4_hour_meeting_room_use_fully_inclusive', @$result[24]->package_fully_inclusive, $data = "No") ?> value="No">No</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-2" style="border: 2px solid #FFF; margin-top: 17px">
                            <div class="form-group">
                                <select name="free_4_hour_meeting_room_use_international" class="form-control">
                                    <option value="">Select International</option>
                                    <option <?php echo $CI->checkSelected('free_4_hour_meeting_room_use_international', @$result[24]->package_international, $data = "Yes") ?> value="Yes">Yes</option>
                                    <option <?php echo $CI->checkSelected('free_4_hour_meeting_room_use_international', @$result[24]->package_international, $data = "No") ?> value="No">No</option>
                                </select>
                            </div>
                        </div>

                    </div>

                    <div class="col-md-12" style="margin-bottom: 10px;">

                        <div class="col-md-2" style="background: #368ca3; border: 2px solid #FFF; height: 68px; display : flex; align-items : center; ">
                            <p style="color: white; font-size: 14px; text-align: left; font-weight: bold">Bound Memorandum & Articles of Association</p>
                        </div>

                        <div class="col-md-2" style="vertical-align: middle; border: 2px solid #FFF; margin-top: 17px">

                            <div class="form-group">

                                <select name="bound_memorandum_articles_of_association_digital" class="form-control">
                                    <option value="">Select Digital</option>
                                    <option <?php echo $CI->checkSelected('bound_memorandum_articles_of_association_digital', @$result[25]->package_digital, $data = "Yes") ?> value="Yes">Yes</option>
                                    <option <?php echo $CI->checkSelected('bound_memorandum_articles_of_association_digital', @$result[25]->package_digital, $data = "No") ?> value="No">No</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-2" style="border: 2px solid #FFF; margin-top: 17px">
                            <div class="form-group">
                                <select name="bound_memorandum_articles_of_association_digital_print" class="form-control">
                                    <option value="">Select Digital & Print</option>
                                    <option <?php echo $CI->checkSelected('bound_memorandum_articles_of_association_digital_print', @$result[25]->package_digital_print, $data = "Yes") ?> value="Yes">Yes</option>
                                    <option <?php echo $CI->checkSelected('bound_memorandum_articles_of_association_digital_print', @$result[25]->package_digital_print, $data = "No") ?> value="No">No</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-2" style="border: 2px solid #FFF; margin-top: 17px">
                            <div class="form-group">
                                <select name="bound_memorandum_articles_of_association_privacy" class="form-control">
                                    <option value="">Select Privacy</option>
                                    <option <?php echo $CI->checkSelected('bound_memorandum_articles_of_association_privacy', @$result[25]->package_privacy, $data = "Yes") ?> value="Yes">Yes</option>
                                    <option <?php echo $CI->checkSelected('bound_memorandum_articles_of_association_privacy', @$result[25]->package_privacy, $data = "No") ?> value="No">No</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-2" style="border: 2px solid #FFF; margin-top: 17px">
                            <div class="form-group">
                                <select name="bound_memorandum_articles_of_association_fully_inclusive" class="form-control">
                                    <option value="">Select Fully Inclusive</option>
                                    <option <?php echo $CI->checkSelected('bound_memorandum_articles_of_association_fully_inclusive', @$result[25]->package_fully_inclusive, $data = "Yes") ?> value="Yes">Yes</option>
                                    <option <?php echo $CI->checkSelected('bound_memorandum_articles_of_association_fully_inclusive', @$result[25]->package_fully_inclusive, $data = "No") ?> value="No">No</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-2" style="border: 2px solid #FFF; margin-top: 17px">
                            <div class="form-group">
                                <select name="bound_memorandum_articles_of_association_international" class="form-control">
                                    <option value="">Select International</option>
                                    <option <?php echo $CI->checkSelected('bound_memorandum_articles_of_association_international', @$result[25]->package_international, $data = "Yes") ?> value="Yes">Yes</option>
                                    <option <?php echo $CI->checkSelected('bound_memorandum_articles_of_association_international', @$result[25]->package_international, $data = "No") ?> value="No">No</option>
                                </select>
                            </div>
                        </div>

                    </div>

                    <div class="col-md-12" style="margin-bottom: 10px;">

                        <div class="col-md-2" style="background: #368ca3; border: 2px solid #FFF; height: 68px; display : flex; align-items : center; ">
                            <p style="color: white; font-size: 14px; text-align: left; font-weight: bold">Printed minutes of first board meeting</p>
                        </div>

                        <div class="col-md-2" style="vertical-align: middle; border: 2px solid #FFF; margin-top: 17px">

                            <div class="form-group">

                                <select name="printed_minutes_of_first_board_meeting_digital" class="form-control">
                                    <option value="">Select Digital</option>
                                    <option <?php echo $CI->checkSelected('printed_minutes_of_first_board_meeting_digital', @$result[26]->package_digital, $data = "Yes") ?> value="Yes">Yes</option>
                                    <option <?php echo $CI->checkSelected('printed_minutes_of_first_board_meeting_digital', @$result[26]->package_digital, $data = "No") ?> value="No">No</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-2" style="border: 2px solid #FFF; margin-top: 17px">
                            <div class="form-group">
                                <select name="printed_minutes_of_first_board_meeting_digital_print" class="form-control">
                                    <option value="">Select Digital & Print</option>
                                    <option <?php echo $CI->checkSelected('printed_minutes_of_first_board_meeting_digital_print', @$result[26]->package_digital_print, $data = "Yes") ?> value="Yes">Yes</option>
                                    <option <?php echo $CI->checkSelected('printed_minutes_of_first_board_meeting_digital_print', @$result[26]->package_digital_print, $data = "No") ?> value="No">No</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-2" style="border: 2px solid #FFF; margin-top: 17px">
                            <div class="form-group">
                                <select name="printed_minutes_of_first_board_meeting_privacy" class="form-control">
                                    <option value="">Select Privacy</option>
                                    <option <?php echo $CI->checkSelected('printed_minutes_of_first_board_meeting_privacy', @$result[26]->package_privacy, $data = "Yes") ?> value="Yes">Yes</option>
                                    <option <?php echo $CI->checkSelected('printed_minutes_of_first_board_meeting_privacy', @$result[26]->package_privacy, $data = "No") ?> value="No">No</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-2" style="border: 2px solid #FFF; margin-top: 17px">
                            <div class="form-group">
                                <select name="printed_minutes_of_first_board_meeting_fully_inclusive" class="form-control">
                                    <option value="">Select Fully Inclusive</option>
                                    <option <?php echo $CI->checkSelected('printed_minutes_of_first_board_meeting_fully_inclusive', @$result[26]->package_fully_inclusive, $data = "Yes") ?> value="Yes">Yes</option>
                                    <option <?php echo $CI->checkSelected('printed_minutes_of_first_board_meeting_fully_inclusive', @$result[26]->package_fully_inclusive, $data = "No") ?> value="No">No</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-2" style="border: 2px solid #FFF; margin-top: 17px">
                            <div class="form-group">
                                <select name="printed_minutes_of_first_board_meeting_international" class="form-control">
                                    <option value="">Select International</option>
                                    <option <?php echo $CI->checkSelected('printed_minutes_of_first_board_meeting_international', @$result[26]->package_international, $data = "Yes") ?> value="Yes">Yes</option>
                                    <option <?php echo $CI->checkSelected('printed_minutes_of_first_board_meeting_international', @$result[26]->package_international, $data = "No") ?> value="No">No</option>
                                </select>
                            </div>
                        </div>

                    </div>

                    <div class="col-md-12" style="margin-bottom: 10px;">

                        <div class="col-md-2" style="background: #368ca3; border: 2px solid #FFF; height: 68px; display : flex; align-items : center; ">
                            <p style="color: white; font-size: 14px; text-align: left; font-weight: bold">Confirmation statement filing service</p>
                        </div>

                        <div class="col-md-2" style="vertical-align: middle; border: 2px solid #FFF; margin-top: 17px">

                            <div class="form-group">

                                <select name="confirmation_statement_filing_service_digital" class="form-control">
                                    <option value="">Select Digital</option>
                                    <option <?php echo $CI->checkSelected('confirmation_statement_filing_service_digital', @$result[27]->package_digital, $data = "Yes") ?> value="Yes">Yes</option>
                                    <option <?php echo $CI->checkSelected('confirmation_statement_filing_service_digital', @$result[27]->package_digital, $data = "No") ?> value="No">No</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-2" style="border: 2px solid #FFF; margin-top: 17px">
                            <div class="form-group">
                                <select name="confirmation_statement_filing_service_digital_print" class="form-control">
                                    <option value="">Select Digital & Print</option>
                                    <option <?php echo $CI->checkSelected('confirmation_statement_filing_service_digital_print', @$result[27]->package_digital_print, $data = "Yes") ?> value="Yes">Yes</option>
                                    <option <?php echo $CI->checkSelected('confirmation_statement_filing_service_digital_print', @$result[27]->package_digital_print, $data = "No") ?> value="No">No</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-2" style="border: 2px solid #FFF; margin-top: 17px">
                            <div class="form-group">
                                <select name="confirmation_statement_filing_service_privacy" class="form-control">
                                    <option value="">Select Privacy</option>
                                    <option <?php echo $CI->checkSelected('confirmation_statement_filing_service_privacy', @$result[27]->package_privacy, $data = "Yes") ?> value="Yes">Yes</option>
                                    <option <?php echo $CI->checkSelected('confirmation_statement_filing_service_privacy', @$result[27]->package_privacy, $data = "No") ?> value="No">No</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-2" style="border: 2px solid #FFF; margin-top: 17px">
                            <div class="form-group">
                                <select name="confirmation_statement_filing_service_fully_inclusive" class="form-control">
                                    <option value="">Select Fully Inclusive</option>
                                    <option <?php echo $CI->checkSelected('confirmation_statement_filing_service_fully_inclusive', @$result[27]->package_fully_inclusive, $data = "Yes") ?> value="Yes">Yes</option>
                                    <option <?php echo $CI->checkSelected('confirmation_statement_filing_service_fully_inclusive', @$result[27]->package_fully_inclusive, $data = "No") ?> value="No">No</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-2" style="border: 2px solid #FFF; margin-top: 17px">
                            <div class="form-group">
                                <select name="confirmation_statement_filing_service_international" class="form-control">
                                    <option value="">Select International</option>
                                    <option <?php echo $CI->checkSelected('confirmation_statement_filing_service_international', @$result[27]->package_international, $data = "Yes") ?> value="Yes">Yes</option>
                                    <option <?php echo $CI->checkSelected('confirmation_statement_filing_service_international', @$result[27]->package_international, $data = "No") ?> value="No">No</option>
                                </select>
                            </div>
                        </div>

                    </div>

                    <div class="col-md-12" style="margin-bottom: 10px;">

                        <div class="col-md-2" style="background: #368ca3; border: 2px solid #FFF; height: 68px; display : flex; align-items : center; ">
                            <p style="color: white; font-size: 14px; text-align: left; font-weight: bold">International post forwarding</p>
                        </div>

                        <div class="col-md-2" style="vertical-align: middle; border: 2px solid #FFF; margin-top: 17px">

                            <div class="form-group">

                                <select name="international_post_forwarding_digital" class="form-control">
                                    <option value="">Select Digital</option>
                                    <option <?php echo $CI->checkSelected('international_post_forwarding_digital', @$result[28]->package_digital, $data = "Yes") ?> value="Yes">Yes</option>
                                    <option <?php echo $CI->checkSelected('international_post_forwarding_digital', @$result[28]->package_digital, $data = "No") ?> value="No">No</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-2" style="border: 2px solid #FFF; margin-top: 17px">
                            <div class="form-group">
                                <select name="international_post_forwarding_digital_print" class="form-control">
                                    <option value="">Select Digital & Print</option>
                                    <option <?php echo $CI->checkSelected('international_post_forwarding_digital_print', @$result[28]->package_digital_print, $data = "Yes") ?> value="Yes">Yes</option>
                                    <option <?php echo $CI->checkSelected('international_post_forwarding_digital_print', @$result[28]->package_digital_print, $data = "No") ?> value="No">No</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-2" style="border: 2px solid #FFF; margin-top: 17px">
                            <div class="form-group">
                                <select name="international_post_forwarding_privacy" class="form-control">
                                    <option value="">Select Privacy</option>
                                    <option <?php echo $CI->checkSelected('international_post_forwarding_privacy', @$result[28]->package_privacy, $data = "Yes") ?> value="Yes">Yes</option>
                                    <option <?php echo $CI->checkSelected('international_post_forwarding_privacy', @$result[28]->package_privacy, $data = "No") ?> value="No">No</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-2" style="border: 2px solid #FFF; margin-top: 17px">
                            <div class="form-group">
                                <select name="international_post_forwarding_fully_inclusive" class="form-control">
                                    <option value="">Select Fully Inclusive</option>
                                    <option <?php echo $CI->checkSelected('international_post_forwarding_fully_inclusive', @$result[28]->package_fully_inclusive, $data = "Yes") ?> value="Yes">Yes</option>
                                    <option <?php echo $CI->checkSelected('international_post_forwarding_fully_inclusive', @$result[28]->package_fully_inclusive, $data = "No") ?> value="No">No</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-2" style="border: 2px solid #FFF; margin-top: 17px">
                            <div class="form-group">
                                <select name="international_post_forwarding_international" class="form-control">
                                    <option value="">Select International</option>
                                    <option <?php echo $CI->checkSelected('international_post_forwarding_international', @$result[28]->package_international, $data = "Yes") ?> value="Yes">Yes</option>
                                    <option <?php echo $CI->checkSelected('international_post_forwarding_international', @$result[28]->package_international, $data = "No") ?> value="No">No</option>
                                </select>
                            </div>
                        </div>


                    </div>

                    <div class="col-md-12" style="margin-bottom: 10px;">

                        <div class="col-md-2" style="background: #368ca3; border: 2px solid #FFF; height: 68px; display : flex; align-items : center; ">
                            <p style="color: white; font-size: 14px; text-align: left; font-weight: bold">FedEx worldwide delivery for company documents</p>
                        </div>

                        <div class="col-md-2" style="vertical-align: middle; border: 2px solid #FFF; margin-top: 17px">

                            <div class="form-group">

                                <select name="fedex_worldwide_delivery_digital" class="form-control">
                                    <option value="">Select Digital</option>
                                    <option <?php echo $CI->checkSelected('fedex_worldwide_delivery_digital', @$result[29]->package_digital, $data = "Yes") ?> value="Yes">Yes</option>
                                    <option <?php echo $CI->checkSelected('fedex_worldwide_delivery_digital', @$result[29]->package_digital, $data = "No") ?> value="No">No</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-2" style="border: 2px solid #FFF; margin-top: 17px">
                            <div class="form-group">
                                <select name="fedex_worldwide_delivery_digital_print" class="form-control">
                                    <option value="">Select Digital & Print</option>
                                    <option <?php echo $CI->checkSelected('fedex_worldwide_delivery_digital_print', @$result[29]->package_digital_print, $data = "Yes") ?> value="Yes">Yes</option>
                                    <option <?php echo $CI->checkSelected('fedex_worldwide_delivery_digital_print', @$result[29]->package_digital_print, $data = "No") ?> value="No">No</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-2" style="border: 2px solid #FFF; margin-top: 17px">
                            <div class="form-group">
                                <select name="fedex_worldwide_privacy" class="form-control">
                                    <option value="">Select Privacy</option>
                                    <option <?php echo $CI->checkSelected('fedex_worldwide_privacy', @$result[29]->package_privacy, $data = "Yes") ?> value="Yes">Yes</option>
                                    <option <?php echo $CI->checkSelected('fedex_worldwide_privacy', @$result[29]->package_privacy, $data = "No") ?> value="No">No</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-2" style="border: 2px solid #FFF; margin-top: 17px">
                            <div class="form-group">
                                <select name="fedex_worldwide_delivery_fully_inclusive" class="form-control">
                                    <option value="">Select Fully Inclusive</option>
                                    <option <?php echo $CI->checkSelected('fedex_worldwide_delivery_fully_inclusive', @$result[29]->package_fully_inclusive, $data = "Yes") ?> value="Yes">Yes</option>
                                    <option <?php echo $CI->checkSelected('fedex_worldwide_delivery_fully_inclusive', @$result[29]->package_fully_inclusive, $data = "No") ?> value="No">No</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-2" style="border: 2px solid #FFF; margin-top: 17px">
                            <div class="form-group">
                                <select name="fedex_worldwide_delivery_international" class="form-control">
                                    <option value="">Select International</option>
                                    <option <?php echo $CI->checkSelected('fedex_worldwide_delivery_international', @$result[29]->package_international, $data = "Yes") ?> value="Yes">Yes</option>
                                    <option <?php echo $CI->checkSelected('fedex_worldwide_delivery_international', @$result[29]->package_international, $data = "No") ?> value="No">No</option>
                                </select>
                            </div>
                        </div>

                    </div>

                    <div class="col-md-12" style="margin-bottom: 10px;">

                        <div class="col-md-2" style="background: #368ca3; border: 2px solid #FFF; height: 68px; display : flex; align-items : center; ">
                            <p style="color: white; font-size: 14px; text-align: left; font-weight: bold">VAT registration</p>
                        </div>

                        <div class="col-md-2" style="vertical-align: middle; border: 2px solid #FFF; margin-top: 17px">

                            <div class="form-group">

                                <select name="vat_registration_digital" class="form-control">
                                    <option value="">Select Digital</option>
                                    <option <?php echo $CI->checkSelected('vat_registration_digital', @$result[30]->package_digital, $data = "Yes") ?> value="Yes">Yes</option>
                                    <option <?php echo $CI->checkSelected('vat_registration_digital', @$result[30]->package_digital, $data = "No") ?> value="No">No</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-2" style="border: 2px solid #FFF; margin-top: 17px">
                            <div class="form-group">
                                <select name="vat_registration_digital_print" class="form-control">
                                    <option value="">Select Digital & Print</option>
                                    <option <?php echo $CI->checkSelected('vat_registration_digital_print', @$result[30]->package_digital_print, $data = "Yes") ?> value="Yes">Yes</option>
                                    <option <?php echo $CI->checkSelected('vat_registration_digital_print', @$result[30]->package_digital_print, $data = "No") ?> value="No">No</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-2" style="border: 2px solid #FFF; margin-top: 17px">
                            <div class="form-group">
                                <select name="vat_registration_privacy" class="form-control">
                                    <option value="">Select Privacy</option>
                                    <option <?php echo $CI->checkSelected('vat_registration_privacy', @$result[30]->package_privacy, $data = "Yes") ?> value="Yes">Yes</option>
                                    <option <?php echo $CI->checkSelected('vat_registration_privacy', @$result[30]->package_privacy, $data = "No") ?> value="No">No</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-2" style="border: 2px solid #FFF; margin-top: 17px">
                            <div class="form-group">
                                <select name="vat_registration_fully_inclusive" class="form-control">
                                    <option value="">Select Fully Inclusive</option>
                                    <option <?php echo $CI->checkSelected('vat_registration_fully_inclusive', @$result[30]->package_fully_inclusive, $data = "Yes") ?> value="Yes">Yes</option>
                                    <option <?php echo $CI->checkSelected('vat_registration_fully_inclusive', @$result[30]->package_fully_inclusive, $data = "No") ?> value="No">No</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-2" style="border: 2px solid #FFF; margin-top: 17px">
                            <div class="form-group">
                                <select name="vat_registration_international" class="form-control">
                                    <option value="">Select International</option>
                                    <option <?php echo $CI->checkSelected('vat_registration_international', @$result[30]->package_international, $data = "Yes") ?> value="Yes">Yes</option>
                                    <option <?php echo $CI->checkSelected('vat_registration_international', @$result[30]->package_international, $data = "No") ?> value="No">No</option>
                                </select>
                            </div>
                        </div>


                    </div>
                    

                    <div class="col-sm-12">

                        <div class="form-group-separator"></div>    
                        
                        <div class="form-group">
                            <div class="col-sm-12">
                                <button onclick="" type="submit" class="col-sm-2 col-sm-offset-5 btn btn-single btn-blue">Compare Packages</button>
                            </div>
                        </div>
                        
                    </div>

                </form>

            </div>
        </div>

    </div>
</div>