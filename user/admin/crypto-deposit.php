      <div class="content-header">
        <div class="container-fluid">
          <div class="row mb-2">
            <div class="col-sm-6">
              <h4 class="m-0 page-title">Crypto Deposit Transaction</h4>
            </div>
            <div class="col-sm-6">
              <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item"><a href="./">Home</a></li>
                <li class="breadcrumb-item active">Deposit</li>
              </ol>
            </div>
          </div>
        </div>
      </div>

    <!-- Main content -->
    <section class="content">
        <div class="container-fluid mb-5">


            <div class="row mb-5" id="cancel-row">

                <div class="col-xl-12 col-lg-12 col-sm-12 layout-spacing mb-4 mt-4">
                    <div class="card card-body br-6">
                        <div class="h4 mb-3">Pending Deposit</div>
                        <div class="table-responsive overflow-auto" style="max-height: 400px;">
                            <table id="tTable" class="table table-hover" style="width:100%">
                                <thead>
                                <tr>
                                    <th nowrap="nowrap">S/N</th>
                                    <th>Amount</th>
                                    <th>Trans ID</th>
                                    <th>User Name</th>
                                    <th>Wallet Address</th>
                                    <th>Crypto Name</th>
                                    <th>Date</th>
                                    <th>Status</th>
                                    <th class="text-center dt-no-sorting">Action</th>
                                </tr>
                                </thead>
                                <tbody>
                                <?php
                                $sql = "SELECT crypto_deposits.*, (SELECT fullname FROM users WHERE userid=crypto_deposits.userid) AS fullname, (SELECT currency_symbol FROM currencies WHERE id=(SELECT currency FROM users WHERE userid=crypto_deposits.userid)) AS curr, (SELECT crypto_name FROM crypto_currency WHERE id=crypto_deposits.crypto_id) AS crypto_name FROM crypto_deposits WHERE crypto_status='0' ORDER BY id DESC";

                                $stmt = $cons->query($sql);
                                $sn=1;
                                while ($row = $stmt->fetch_object()){
                                    $crypto_status = depositStatus($row->crypto_status);

                                    $fullName = $row->fullname;
                                    $currency = $row->curr;

                                    ?>
                                    <tr>
                                        <td><?= $sn++ ?></td>
                                        <td nowrap="nowrap"><?=$currency.$row->amount ?></td>
                                        <td nowrap="nowrap"><?= $row->refno?></td>
                                        <td><?=$fullName?></td>
                                        <td nowrap="nowrap"><?= $row->wallet_address ?></td>
                                        <td><?= $row->crypto_name ?></td>
                                        <td><?= $row->created_at ?></td>
                                        <td nowrap="nowrap"><?= $crypto_status ?></td>
                                        <td class="text-center">
                                            <a href="./viewcrypto-deposit?id=<?=md5($row->refno); ?>" class="btn btn-primary">View</a> 
                                        </td>
                                    </tr>
                                    <?php
                                }
                                ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

            </div>


            <div class="row mb-5" id="cancel-row">

                <div class="col-xl-12 col-lg-12 col-sm-12 layout-spacing mb-4 mt-4">
                    <div class="card card-body br-6">
                        <div class="h4 mb-3">Deposit History</div>
                        <div class="table-responsive overflow-auto" style="max-height: 400px;">
                            <table id="tTable" class="table table-hover" style="width:100%">
                                <thead>
                                <tr>
                                    <th nowrap="nowrap">S/N</th>
                                    <th nowrap="nowrap">Amount</th>
                                    <th nowrap="nowrap">Trans ID</th>
                                    <th>User Name</th>
                                    <th nowrap="nowrap">Wallet Address</th>
                                    <th nowrap="nowrap">Crypto Name</th>
                                    <th>Date</th>
                                    <th>Status</th>
                                    <th class="text-center dt-no-sorting">Action</th>
                                </tr>
                                </thead>
                                <tbody>
                                <?php
                                $sql = "SELECT crypto_deposits.*, (SELECT fullname FROM users WHERE userid=crypto_deposits.userid) AS fullname, (SELECT currency_symbol FROM currencies WHERE id=(SELECT currency FROM users WHERE userid=crypto_deposits.userid)) AS curr, (SELECT crypto_name FROM crypto_currency WHERE id=crypto_deposits.crypto_id) AS crypto_name FROM crypto_deposits WHERE crypto_status!='0' ORDER BY id DESC";

                                $stmt = $cons->query($sql);
                                $sn=1;
                                while ($row = $stmt->fetch_object()){
                                    $crypto_status = depositStatus($row->crypto_status);

                                    $fullName = $row->fullname;
                                    $currency = $row->curr;

                                    ?>
                                    <tr>
                                        <td><?= $sn++ ?></td>
                                        <td nowrap="nowrap"><?=$currency.$row->amount ?></td>
                                        <td nowrap="nowrap"><?= $row->refno?></td>
                                        <td><?=$fullName?></td>
                                        <td nowrap="nowrap"><?= $row->wallet_address ?></td>
                                        <td><?= $row->crypto_name ?></td>
                                        <td><?= $row->created_at ?></td>
                                        <td nowrap="nowrap"><?= $crypto_status ?></td>
                                        <td class="text-center">
                                            <a href="./viewcrypto-deposit?id=<?=md5($row->refno); ?>" class="btn btn-primary">View</a> 
                                        </td>
                                    </tr>
                                    <?php
                                }
                                ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>


