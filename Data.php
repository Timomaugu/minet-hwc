<?php


?>

  <div class="content">
            <div class="col-lg-12">
                <div class="hpanel hred">
                    <div class="panel-heading">
                        <div class="panel-tools">
                            <a class="showhide"><i class="fa fa-chevron-up"></i></a>
                        </div>
                      <i> @Session["Username"]'s Tickets</i>
                    </div>

                    <div class="panel-body">
                        <table id="mytable1" class="table table-striped table-bordered dt-responsive nowrap" width="100%" cellspacing="0">
                            <thead>
                                <tr>
                                    <th>Ticket</th>
                                    <th>Name</th>
                                    <th>TSC NO</th>
                                    <th>County</th>
                                    <th>Mobile</th>
                                    <th>Source</th>
                                    <th>Hit Date</th>
                                    <th>Request</th>
                                    <th>Feedback</th>
                                </tr>
                            </thead>
                            @foreach (var item in Model.Incidences)
                            {
                                <tr>
                                    <td>@item.RegistrationID</td>
                                    <td>@item.Name</td>
                                    <td>@item.TSCNO</td>
                                    <td>@item.County</td>
                                    <td>@item.CellPhone</td>
                                    <td>@item.Source</td>
                                    <td>@item.DateServed</td>
                                    <td>@item.Request</td>
                                    <td>@item.FeedBack</td>
                                </tr>
                            }
                        </table>
                    </div>
                </div>
            </div>
        </div>