<table style="border-collapse: collapse; font-size: 11px;">

    <thead style="font-weight: bold; vertical-align: middle;">

        
        <tr>
            <td colspan="52" style="font-size: 16px; font-weight: bold;">
                MASTER LIST ECOSHRIMP MEMBER OF PT. ALTER TRADE INDONESIA
            </td>
        </tr>

        
        <tr>
            <td colspan="52" style="font-weight: bold; color: #FF0000;">
                Update: <?php echo e(now()->format('F Y')); ?>

            </td>
        </tr>

        
        <tr>
            <td colspan="52" style="height: 15px;">
                
            </td>
        </tr>

        
        <tr style="background-color:#f8f9fa; text-align: center;">
            <th rowspan="2">No</th>
            <th rowspan="2">Reg</th>
            <th rowspan="2">Code</th>
            <th rowspan="2">Location</th>
            <th rowspan="2">Name of Farms</th>
            <th rowspan="2">Name of Farmer</th>
            <th rowspan="2">Assistant of Farmer</th>
            <th rowspan="2">Name of Caretaker</th>
            <th rowspan="2">Total Area (Ha)</th>
            <th rowspan="2">Effective Area (Ha)</th>
            <th rowspan="2">Date</th>
            <th rowspan="2">Hour</th>
            <th rowspan="2">INISIAL / INTERNAL</th>
            <th rowspan="2">Name of Inspector</th>
            <th rowspan="2">Legality of Farms</th>
            <th rowspan="2">Total Pond</th>
            <th rowspan="2">Date Agreement</th>
            <th rowspan="2">Status of Farms</th>
            <th rowspan="2">Register Members</th>
            <th rowspan="2">Farm Location</th>

            <th colspan="6" style="background-color:#e2f5e2;">Shrimp</th>
            <th colspan="6" style="background-color:#e6f9f0;">Milkfish</th>
            <th colspan="5" style="background-color:#fff9e6;">Other Species</th>
            <th colspan="8" style="background-color:#e9f7fb;">Supporting Inputs</th>
            <th colspan="7" style="background-color:#fdeaea;">Audit / Training</th>
        </tr>
        <tr style="background-color:#f8f9fa; text-align: center;">
            
            <th>Date</th>
            <th>Pond</th>
            <th>Type</th>
            <th>Total</th>
            <th>Source</th>
            <th>Harvest Plan</th>
            
            <th>Date</th>
            <th>Pond</th>
            <th>Type</th>
            <th>Total</th>
            <th>Source</th>
            <th>Est. Harvest (Kg)</th>
            
            <th>Date</th>
            <th>Species</th>
            <th>Type</th>
            <th>Total</th>
            <th>Source</th>
            
            <th>Input Name</th>
            <th>Date</th>
            <th>Pond</th>
            <th>Qty</th>
            <th>Unit</th>
            <th>Allowed/Forbidden</th>
            <th>Phase</th>
            <th>Supplier</th>
            
            <th>Findings</th>
            <th>Training Date</th>
            <th>Training Hour</th>
            <th>Legality</th>
            <th>Certificate</th>
            <th>Location</th>
            <th>File Inspection</th>
        </tr>
    </thead>

    <tbody>
        <?php $__empty_1 = true; $__currentLoopData = $ponds; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $pond): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <?php
                // Hitung jumlah baris yang dibutuhkan untuk tambak ini
                $shrimpCount = $pond->shrimpSeedSpreads->count();
                $milkfishCount = $pond->milkfishSeedSpreads->count();
                $otherCount = $pond->otherSpeciesSeedSpreads->count();
                $inputCount = $pond->supportingInputs->count();

                // Setidaknya 1 baris, walau datanya kosong
                $maxRows = max(1, $shrimpCount, $milkfishCount, $otherCount, $inputCount);
            ?>

            
            <?php for($i = 0; $i < $maxRows; $i++): ?>
                <tr>
                    
                    <?php if($i == 0): ?>
                        <td rowspan="<?php echo e($maxRows); ?>" style="text-align: center;"><?php echo e($loop->iteration); ?></td>
                        <td rowspan="<?php echo e($maxRows); ?>"><?php echo e($pond->registration->reg ?? '-'); ?></td>
                        <td rowspan="<?php echo e($maxRows); ?>"><?php echo e($pond->code); ?></td>
                        <td rowspan="<?php echo e($maxRows); ?>"><?php echo e($pond->regency?->regency_name ?? '-'); ?></td>
                        <td rowspan="<?php echo e($maxRows); ?>"><?php echo e($pond->name_of_farm); ?></td>
                        <td rowspan="<?php echo e($maxRows); ?>"><?php echo e($pond->farmer->name_of_farmer ?? '-'); ?></td>
                        <td rowspan="<?php echo e($maxRows); ?>"><?php echo e($pond->farmer->assistant_of_farmer ?? '-'); ?></td>
                        <td rowspan="<?php echo e($maxRows); ?>"><?php echo e($pond->farmer->name_of_caretaker ?? '-'); ?></td>
                        <td rowspan="<?php echo e($maxRows); ?>" style="text-align: center;"><?php echo e($pond->total_area); ?></td>
                        <td rowspan="<?php echo e($maxRows); ?>" style="text-align: center;"><?php echo e($pond->effective_area); ?></td>
                        <td rowspan="<?php echo e($maxRows); ?>"><?php echo e($pond->registration_date?->format('d-m-Y') ?? '-'); ?></td>
                        <td rowspan="<?php echo e($maxRows); ?>">
                            <?php if($pond->activity_start_hour || $pond->activity_end_hour): ?>
                                <?php echo e($pond->activity_start_hour?->format('H:i') ?? '...'); ?> - <?php echo e($pond->activity_end_hour?->format('H:i') ?? '...'); ?>

                            <?php else: ?>
                                -
                            <?php endif; ?>
                        </td>
                        <td rowspan="<?php echo e($maxRows); ?>"><?php echo e($pond->registered_by_initials ?? '-'); ?></td>
                        <td rowspan="<?php echo e($maxRows); ?>"><?php echo e($pond->inspector->nama ?? '-'); ?></td>
                        <td rowspan="<?php echo e($maxRows); ?>"><?php echo e($pond->legality_of_farm ?? '-'); ?></td>
                        <td rowspan="<?php echo e($maxRows); ?>" style="text-align: center;">-</td> 
                        <td rowspan="<?php echo e($maxRows); ?>"><?php echo e($pond->registration->approved_at?->format('d-m-Y') ?? '-'); ?></td>
                        <td rowspan="<?php echo e($maxRows); ?>"><?php echo e($pond->farm_status); ?></td>
                        <td rowspan="<?php echo e($maxRows); ?>"><?php echo e($pond->registration->approved_at?->format('d-m-Y') ?? '-'); ?></td>
                        <?php
                           $locationParts = [
                                $pond->village?->village_name,
                                $pond->subdistrict?->subdistrict_name,
                                $pond->regency?->regency_name,
                            ];
                            $farmLocation = implode(', ', array_filter($locationParts));
                        ?>
                        <td rowspan="<?php echo e($maxRows); ?>"><?php echo e($farmLocation ?: '-'); ?></td>
                    <?php endif; ?>

                    

                    <?php
                        // Ambil data untuk baris ke-$i (jika ada)
                        $shrimp = $pond->shrimpSeedSpreads->get($i);
                        $milkfish = $pond->milkfishSeedSpreads->get($i);
                        $other = $pond->otherSpeciesSeedSpreads->get($i);
                        $input = $pond->supportingInputs->get($i);
                    ?>

                    
                    <td><?php echo e($shrimp?->date ?? '-'); ?></td>
                    <td style="text-align: center;"><?php echo e($shrimp?->number_of_pond ?? '-'); ?></td>
                    <td><?php echo e($shrimp?->type_of_stock ?? '-'); ?></td>
                    <td style="text-align: center;"><?php echo e($shrimp?->total_release ?? '-'); ?></td>
                    <td><?php echo e($shrimp?->name_of_supplier ?? '-'); ?></td>
                    <td><?php echo e($shrimp?->harvest_plan ?? '-'); ?></td>

                    
                    <td><?php echo e($milkfish?->date ?? '-'); ?></td>
                    <td style="text-align: center;"><?php echo e($milkfish?->number_of_pond ?? '-'); ?></td>
                    <td><?php echo e($milkfish?->type_of_stock ?? '-'); ?></td>
                    <td style="text-align: center;"><?php echo e($milkfish?->total_release ?? '-'); ?></td>
                    <td><?php echo e($milkfish?->name_of_supplier ?? '-'); ?></td>
                    <td style="text-align: center;"><?php echo e($milkfish?->estimated_harvest_kg ?? '-'); ?></td>

                    
                    <td><?php echo e($other?->date ?? '-'); ?></td>
                    <td><?php echo e($other?->species ?? '-'); ?></td>
                    <td><?php echo e($other?->type_of_stock ?? '-'); ?></td>
                    <td style="text-align: center;"><?php echo e($other?->total_release ?? '-'); ?></td>
                    <td><?php echo e($other?->name_of_supplier ?? '-'); ?></td>

                    
                    <td><?php echo e($input?->name_of_input ?? '-'); ?></td>
                    <td><?php echo e($input?->date ?? '-'); ?></td>
                    <td style="text-align: center;"><?php echo e($input?->number_of_pond ?? '-'); ?></td>
                    <td style="text-align: center;"><?php echo e($input?->quantity ?? '-'); ?></td>
                    <td><?php echo e($input?->unit ?? '-'); ?></td>
                    <td style="text-align: center;">-</td>
                    <td style="text-align: center;">-</td>
                    <td><?php echo e($input?->name_of_supplier ?? '-'); ?></td>

                    
                    <td style="text-align: center;">-</td>
                    <td style="text-align: center;">-</td>
                    <td style="text-align: center;">-</td>
                    <td style="text-align: center;">-</td>
                    <td style="text-align: center;">-</td>
                    <td style="text-align: center;">-</td>
                    <td style="text-align: center;">-</td>
                </tr>
            <?php endfor; ?>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr>
                <td colspan="52" style="text-align: center; padding: 20px;">
                    Data Tidak Ditemukan
                </td>
            </tr>
        <?php endif; ?>
    </tbody>
</table>
<?php /**PATH D:\ProjectAtina\project-atina\resources\views/inspektur/laporan/excel/masterlist-excel.blade.php ENDPATH**/ ?>