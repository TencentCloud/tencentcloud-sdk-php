<?php
/*
 * Copyright (c) 2017-2025 Tencent. All Rights Reserved.
 *
 * Licensed under the Apache License, Version 2.0 (the "License");
 * you may not use this file except in compliance with the License.
 * You may obtain a copy of the License at
 *
 *    http://www.apache.org/licenses/LICENSE-2.0
 *
 * Unless required by applicable law or agreed to in writing, software
 * distributed under the License is distributed on an "AS IS" BASIS,
 * WITHOUT WARRANTIES OR CONDITIONS OF ANY KIND, either express or implied.
 * See the License for the specific language governing permissions and
 * limitations under the License.
 */
namespace TencentCloud\Cbs\V20170312\Models;
use TencentCloud\Common\AbstractModel;

/**
 * DeleteDiskSecurityConfigurations请求参数结构体
 *
 * @method boolean getBindAutoSnapshotPolicy() 获取是否删除BindAutoSnapshotPolicy项配置， 为true时，删除
 * @method void setBindAutoSnapshotPolicy(boolean $BindAutoSnapshotPolicy) 设置是否删除BindAutoSnapshotPolicy项配置， 为true时，删除
 * @method boolean getBackupDeleteDisk() 获取是否删除BackupDeleteDisk项配置， 为true时，删除
 * @method void setBackupDeleteDisk(boolean $BackupDeleteDisk) 设置是否删除BackupDeleteDisk项配置， 为true时，删除
 */
class DeleteDiskSecurityConfigurationsRequest extends AbstractModel
{
    /**
     * @var boolean 是否删除BindAutoSnapshotPolicy项配置， 为true时，删除
     */
    public $BindAutoSnapshotPolicy;

    /**
     * @var boolean 是否删除BackupDeleteDisk项配置， 为true时，删除
     */
    public $BackupDeleteDisk;

    /**
     * @param boolean $BindAutoSnapshotPolicy 是否删除BindAutoSnapshotPolicy项配置， 为true时，删除
     * @param boolean $BackupDeleteDisk 是否删除BackupDeleteDisk项配置， 为true时，删除
     */
    function __construct()
    {

    }

    /**
     * For internal only. DO NOT USE IT.
     */
    public function deserialize($param)
    {
        if ($param === null) {
            return;
        }
        if (array_key_exists("BindAutoSnapshotPolicy",$param) and $param["BindAutoSnapshotPolicy"] !== null) {
            $this->BindAutoSnapshotPolicy = $param["BindAutoSnapshotPolicy"];
        }

        if (array_key_exists("BackupDeleteDisk",$param) and $param["BackupDeleteDisk"] !== null) {
            $this->BackupDeleteDisk = $param["BackupDeleteDisk"];
        }
    }
}
