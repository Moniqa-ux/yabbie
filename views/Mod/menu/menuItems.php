<!--        <link rel="stylesheet" href="https://netdna.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
        <link rel="stylesheet" href="https://netdna.bootstrapcdn.com/font-awesome/4.2.0/css/font-awesome.min.css">-->

<div class="page-title">

    <div class="title-env">
        <h1 class="title">Add Menu</h1>
        <!--<p class="description">Plain text boxes, select dropdowns and other basic form elements</p>-->
    </div>

    <div class="breadcrumb-env">

        <ol class="breadcrumb bc-1">

            <li>
                <a href="#"><i class="fa-home"></i>Home</a>
            </li>

            <li>
                <a href="#">Layouts</a>
            </li>

            <li>
                <a href="#">Menus</a>
            </li>

            <li class="active">
                <strong>Add Menu Item</strong>
            </li>

        </ol>

    </div>

</div>


<div class="row">

    <!--<div class="col-sm-12">-->

        <div class="panel panel-default">

            <div class="panel-heading" style="padding-bottom: 0px">

                <div class="col-md-6">
                    <h3 class="panel-title" style="margin-top: 9px; margin-left: -14px">Add Menu</h3>
                </div>                

                <div class="col-md-6">
                    <div class="panel-options">
                        <div class="form-group pull-right">                       
                            <a href="<?php echo base_url('Mod/Menu/manage'); ?>" style="" class="btn btn-white btn-single" > Manage Menus</a>                    
                        </div>
                    </div>
                </div>

            </div>

            <div class="panel-body">

<!--                                <div class="col-md-6">
                                    <div class="panel panel-blue" style="border: 2px">
                                        <div class="panel-heading">Edit item</div>
                                        <div class="panel-body">

                                        </div>
                                        
                                        
                                    </div>
                                </div>-->
                
                <div class="col-sm-5" style="position: -webkit-sticky; position: sticky; top: 0; z-index: 10; ">

                    <div class="panel panel-default" id="fixedtop" >

                        <div class="panel-heading" style="padding-bottom: 0px">
                            <h3 style="margin-top: 0px; color: black">Menu Items</h3>
                        </div>

                        <!--<div class="panel-body" style="padding-top: 20px; width: 100%; height: 500px; overflow: auto;">-->
                        <div class="panel-body">

                            <div class="row">

                                <div class="col-md-12" style="color: black">

<!--                                    <h4 style="margin-top: 0px;"><b>Vendors Variables</b></h4>
                                    <p style="margin-bottom: -10px;"><b>Note: </b>Click on a button to copy the text of a button.</p>
                                    <hr style="width: 98%; float: left; margin-bottom: 0px;">-->

                                    <table class="table table-hover" style="width: 98%">

                                        <tr>
                                            <td>
                                            <form id="frmEdit" class="form-horizontal">
                                                <!--<input type="hidden" name="mnu_icon" id="mnu_icon">-->
                                                
                                                <div class="form-group">
                                                    
                                                    <!--<label for="mnu_text" class="col-sm-2 control-label">Text</label>-->
                                                    
                                                    <div class="col-sm-12">
                                                            
                                                        <select id="mnu_text" name="mnu_text" class="form-control">
                                                            <option value="Category">Category</option>
                                                        </select>
                                                            
<!--                                                            <div class="input-group-btn">
                                                                <button id="mnu_iconpicker" class="btn btn-default" data-iconset="fontawesome" data-icon="" type="button"></button>
                                                            </div>-->
                                                            

                                                    </div>
                                                </div>
                                                
                                                <div class="form-group">
                                                    <label for="mnu_href" class="col-sm-2 control-label">URL</label>
                                                    <div class="col-sm-10">
                                                        <input type="text" class="form-control" id="mnu_href" name="mnu_href" placeholder="URL">
                                                    </div>
                                                </div>
                                                
                                                <div class="form-group">
                                                    <label for="mnu_target" class="col-sm-2 control-label">Target</label>
                                                    <div class="col-sm-10">
                                                        <select id="mnu_target" name="mnu_target" class="form-control">
                                                            <option value="_self">Self</option>
                                                            <option value="_blank">Blank</option>
                                                            <option value="_top">Top</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                
                                                <div class="form-group">
                                                    <label for="mnu_title" class="col-sm-2 control-label">Tooltip</label>
                                                    <div class="col-sm-10">
                                                        <input type="text" class="form-control" id="mnu_title" name="mnu_title" placeholder="Text">
                                                    </div>
                                                </div>
                                                
                                            </form>                                            
                                            </td>                                            
                                        </tr>

                                    </table>

                                </div>

                            </div>
                            

                                        <div class="panel-footer">
                                            <button type="button" id="btnUpdate" class="btn btn-primary" disabled><i class="fa fa-refresh"></i> Update</button>
                                            <button type="button" id="btnAdd" class="btn btn-success"><i class="fa fa-plus"></i> Add</button>
                                        </div>
                                                    
                            
                        </div>

                        
                    </div>

                </div>                

             <div class="col-md-7">
                    <div class="panel panel-default">
                        
                        <div class="panel-heading clearfix">
                            <h5 class="pull-left">Menu</h5>
                            <div class="pull-right">
                                <button id="btnOut" type="button" class="btn btn-success"> <i class="glyphicon glyphicon-ok"></i> Save</button>
                            </div>
                        </div>
                        
                        <div class="panel-body" id="cont">
                            <ul id="myList" class="sortableLists list-group">
                                

                            </ul>
                        </div>
                    </div>
                 
                    <label for="out">Output:</label>
                    <textarea id="out" class="form-control" cols="50" rows="10"></textarea>
                    
                </div>

               


            </div>                
        </div>
    </div>

   

<!--</div>-->




<script type="text/javascript">

//    var opacity = $(document).scrollTop();
//
//    opacity = (opacity > 100 ? 100 : opacity) / 100;

    $('#fixedtop').css('box-shadow', '0 1px 3px 0 rgba(32,33,36, ' + 0.9 + ')');


//    $(function () {
//
//        $(window).on('scroll', function () {
//
//            var opacity = $(document).scrollTop();
//
//            opacity = (opacity > 100 ? 100 : opacity) / 100;
//
//            $('#fixedtop').css('box-shadow', '0 1px 3px 0 rgba(32,33,36, ' + opacity + ')');
//
//        });
//
//    });

    function myFunction(inputId, btnID) {

        var copyText = $(inputId);
        var btn = $(btnID).html();
        copyText.val(btn);

        copyText.select();
        document.execCommand("copy");

//        alert("Copied the text: " + copyText.val());

    }


    $(document).ready(function () {

//        $('#company').val(87);
//        $('#vendorContentType').val("Default");
//        $('#status').val(1);


    });


</script>    

