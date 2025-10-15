<?php $CI = & get_instance(); ?>

<div class="page-title">

    <div class="title-env">
        <h1 class="title">View Price Match Booking</h1>
        <!--<p class="description">Plain text boxes, select dropdowns and other basic form elements</p>-->
    </div>

    <div class="breadcrumb-env">

        <ol class="breadcrumb bc-1">
            <li>
                <a href="#"><i class="fa-home"></i>Home</a>
            </li>
            
            <li>
                <a href="#">Price Match Booking</a>
            </li>
            
            <li class="active">
                <strong>View Price Match Booking</strong>
            </li>
            
        </ol>

    </div>

</div>

<div class="row">
    <div class="col-sm-12">

        <div class="panel panel-default">

            <div class="panel-heading" style="padding-bottom: 0px">

                <div class="col-md-6">
                    <h3 class="panel-title" style="margin-top: 9px; margin-left: -14px">Price Match Booking Details</h3>
                </div>                

                <div class="col-md-6">
                    <div class="panel-options">
                        
                        <div class="form-group pull-right" style="margin-left: 10px;">                       
                            <a href="<?php echo base_url('Mod/PriceMatchBookings/manage'); ?>" style="" class="btn btn-white btn-single" > Manage Price Match Booking</a>                    
                        </div>
                        
                    </div>
                </div>

            </div>

            <div class="panel-body">

                <div class="table-responsive" data-pattern="priority-columns" data-focus-btn-icon="fa-asterisk" data-sticky-table-header="true" data-add-display-all-btn="true" data-add-focus-btn="true">

                    <table cellspacing="0" class="table table-small-font table-bordered table-striped table-hover">
                        
                            <tr>
                                <th width="40%">FLG Id</th>
                                <td><?php echo!empty($priceMatchBookingsData->flg_id) ? $priceMatchBookingsData->flg_id : ''; ?></td>
                            </tr>
                            
                            <tr>
                                <th width="40%">REF #</th>
                                <td><?php echo!empty($priceMatchBookingsData->ref_id) ? $priceMatchBookingsData->ref_id : ''; ?></td>
                            </tr>
                            
                            <tr>
                                <th width="40%">Name</th>
                                <td><?php echo!empty($priceMatchBookingsData->name) ? $priceMatchBookingsData->name : ''; ?></td>
                            </tr>
                            
                            <tr>
                                <th width="40%">Email Address</th>
                                <td><?php echo!empty($priceMatchBookingsData->email_address) ? $priceMatchBookingsData->email_address : ''; ?></td>
                            </tr>
                            
                            <tr>
                                <th width="40%">Phone Number</th>
                                <td><?php echo!empty($priceMatchBookingsData->phone_number) ? $priceMatchBookingsData->phone_number : ''; ?></td>
                            </tr>
                            
                            <tr>
                                <th width="40%">Journey From</th>
                                <td><?php echo!empty($priceMatchBookingsData->journey_from) ? $priceMatchBookingsData->journey_from : ''; ?></td>
                            </tr>
                            
                            <tr>
                                <th width="40%">Journey To</th>
                                <td><?php echo!empty($priceMatchBookingsData->journey_to) ? $priceMatchBookingsData->journey_to : ''; ?></td>
                            </tr>
                            
                            <tr>
                                <th width="40%">Time</th>
                                <td><?php echo!empty($priceMatchBookingsData->time) ? $priceMatchBookingsData->time : ''; ?></td>
                            </tr>
                            
                            <tr>
                                <th width="40%">Vehicle Required</th>
                                <td><?php echo!empty($priceMatchBookingsData->vehicle_required) ? $priceMatchBookingsData->vehicle_required : ''; ?></td>
                            </tr>
                            
                            <tr>
                                <th width="40%">Fare Quote</th>
                                <td><?php echo!empty($priceMatchBookingsData->fare_quote) ? $priceMatchBookingsData->fare_quote : ''; ?></td>
                            </tr>
                            
                            <tr>
                                <th width="40%">Fare Quote Received From</th>
                                <td><?php echo!empty($priceMatchBookingsData->fare_quote_received_from) ? $priceMatchBookingsData->fare_quote_received_from: ''; ?></td>
                            </tr>
                            
                            <tr>
                                <th width="40%">Number of Passengers</th>
                                <td><?php echo!empty($priceMatchBookingsData->number_of_passengers) ? $priceMatchBookingsData->number_of_passengers: ''; ?></td>
                            </tr>
                            
                            <tr>
                                <th width="40%">Hand Luggage</th>
                                <td><?php echo!empty($priceMatchBookingsData->hand_luggage) ? $priceMatchBookingsData->hand_luggage: ''; ?></td>
                            </tr>
                            
                            <tr>
                                <th width="40%">Suitcases</th>
                                <td><?php echo!empty($priceMatchBookingsData->suitcases) ? $priceMatchBookingsData->suitcases : ''; ?></td>
                            </tr>
                            
                            <tr>
                                <th width="40%">Child Seat Boosters Required</th>
                                <td><?php echo!empty($priceMatchBookingsData->child_seat_boosters_required) ? $priceMatchBookingsData->child_seat_boosters_required : ''; ?></td>
                            </tr>
                            
                            <tr>
                                <th width="40%">Additional Notes</th>
                                <td><?php echo!empty($priceMatchBookingsData->additional_notes) ? $priceMatchBookingsData->additional_notes : ''; ?></td>
                            </tr>
                            
                            <tr>
                                <th>Created At</th>
                                <td><?php echo!empty($priceMatchBookingsData->created_at) ? date("d M Y", strtotime($priceMatchBookingsData->created_at))  : ''; ?></td>
                            </tr>
                        
                    </table>

                </div>                



            </div>
        </div>

    </div>
</div>