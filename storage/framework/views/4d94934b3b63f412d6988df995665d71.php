<html>

<head>
    <style>
        body {
            font-family: Arial, sans-serif;
        }

        .container {
            width: 80%;
            margin: auto;
            border: 1px solid #ccc;
            padding: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        th,
        td {
            border: 1px solid #ccc;
            padding: 8px;
            text-align: left;
            vertical-align: top;
        }

        th {
            background-color: #0056A7;
            color: white;
        }

        img {
            max-width: 100px;
            max-height: 100px;
            object-fit: contain;
            margin-right: 10px;
        }

        .success-button {
            padding: 10px 20px;
            font-size: 16px;
            font-weight: bold;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s ease, box-shadow 0.3s ease;
            background-color: #28a745;
            color: white;
            margin-right: 5px;
        }

        .success-button:hover {
            background-color: #218838;
            box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>

<body>
    <div class="container">
        <p><strong><?php echo e($details['title']); ?></strong></p>
        <p><strong>Hi User,</strong></p>
        <p><strong><?php echo e($details['message']); ?></strong></p>

        <table>
            <thead>
                <tr>
                    <th colspan="2">Legal Register Compliances</th>
                </tr>
            </thead>
            <tbody>

                <tr>
                    <td><strong>Part:</strong></td>
                    <td><?php echo e($details['part']); ?></td>
                </tr>
                <tr>
                    <td><strong>Section:</strong></td>
                    <td><?php echo e($details['section']); ?></td>
                </tr>
                <tr>
                    <td><strong>Summary item:</strong></td>
                    <td><?php echo e($details['summery']); ?></td>
                </tr>
                <tr>
                    <td><strong>Application:</strong></td>
                    <td><?php echo e($details['department']); ?></td>
                </tr>
                <tr>
                    <td><strong>Compliance:</strong></td>
                    <td><?php echo e($details['compliances']); ?></td>
                </tr>

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($details['compliances'] == 'No'): ?>
                    <tr>
                        <td><strong>Business Unit :</strong></td>
                        <td><?php echo e($details['bu']); ?></td>
                    </tr>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($details['bu'] == 'Rapid Rail'): ?>
                        <tr>
                            <td><strong>Line:</strong></td>
                            <td><?php echo e($details['line_id'] ?? '-'); ?></td>
                        </tr>
                        <tr>
                            <td><strong>Type:</strong></td>
                            <td><?php echo e($details['type_id'] ?? '-'); ?></td>
                        </tr>
                        <tr>
                            <td><strong>Sub Location:</strong></td>
                            <td><?php echo e($details['sub_location_id'] ?? '-'); ?></td>
                        </tr>
                    <?php else: ?>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($details['location_id'])): ?>
                            <tr>
                                <td><strong>Location:</strong></td>
                                <td><?php echo e($details['location_id']); ?></td>
                            </tr>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>


                    <tr>
                        <td><strong>Department:</strong></td>
                        <td><?php echo e($details['send_department']); ?></td>
                    </tr>
                    <tr>
                        <td><strong>Non Conformance:</strong></td>
                        <td><?php echo e($details['conformance']); ?></td>
                    </tr>
                    <tr>
                        <td><strong>Remark:</strong></td>
                        <td><?php echo e($details['remark']); ?></td>
                    </tr>
                    <tr>
                        <td><strong>Issued By:</strong></td>
                        <td><?php echo e($details['issued_by']); ?></td>
                    </tr>
                    <tr>
                        <td><strong>Issue Date:</strong></td>
                        <td><?php echo e($details['issue_date']); ?></td>
                    </tr>
                    <tr>
                        <td><strong>Targeted Date:</strong></td>
                        <td><?php echo e($details['trageted_date']); ?></td>
                    </tr>
                    <tr>
                        <td><strong>Form Status:</strong></td>
                        <td><?php echo e($details['form_status']); ?></td>
                    </tr>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </tbody>
        </table>

        <table style="width: 100%">
            <thead>
                <tr>
                    <th colspan="2">Evidence Upload</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><strong>Evidence Files</strong></td>
                    <td>

                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($details['legalregisterUploads']) && count($details['legalregisterUploads']) > 0): ?>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $details['legalregisterUploads']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $upload): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                <a href="<?php echo e(asset('storage/uploads/legal_register/' . $upload->file_name)); ?>"
                                    target="_blank"
                                    class="file-link btn btn-primary"><?php echo e($upload->file_original_name); ?></a>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                        <?php else: ?>
                            No photos available.
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </td>

                </tr>

                <tr>
                    <td><strong>Remarks:</strong></td>
                    <td><?php echo e($details['remarks']); ?></td>
                </tr>

            </tbody>
        </table>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(isset($details['evaluated_remarks'])): ?>
            <table>
                <tbody>
                    <tr>
                        <th colspan="2">Evaluated Remarks</th>
                    </tr>
                    <tr>
                        <td style="width:30%"><strong>Evaluated Remarks(s):</strong></td>
                        <td style="width:70%"><?php echo e($details['evaluated_remarks']); ?></td>
                    </tr>
                </tbody>
            </table>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(isset($details['recommended_remarks'])): ?>
            <table>
                <tbody>
                    <tr>
                        <th colspan="2">Recommended Remarks</th>
                    </tr>
                    <tr>
                        <td style="width:30%"><strong>Recommended Remarks(s):</strong></td>
                        <td style="width:70%"><?php echo e($details['recommended_remarks']); ?></td>
                    </tr>
                </tbody>
            </table>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(isset($details['approval_remarks'])): ?>
            <table>
                <tbody>
                    <tr>
                        <th colspan="2">Approval Remarks</th>
                    </tr>
                    <tr>
                        <td style="width:30%"><strong>Approval Remarks(s):</strong></td>
                        <td style="width:70%"><?php echo e($details['approval_remarks']); ?></td>
                    </tr>
                </tbody>
            </table>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    </div>
</body>

</html>
<?php /**PATH C:\xampp8.2\htdocs\NeoEHS_Laravel_Complete_Pack\resources\views\admin\legal_register\email\legalregister_form_mail.blade.php ENDPATH**/ ?>