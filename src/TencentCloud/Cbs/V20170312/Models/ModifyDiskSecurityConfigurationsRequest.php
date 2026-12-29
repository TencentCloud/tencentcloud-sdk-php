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
 * ModifyDiskSecurityConfigurations请求参数结构体
 *
 * @method array getBindAutoSnapshotPolicy() 获取<p>默认绑定定期快照策略的可用区集合</p>
 * @method void setBindAutoSnapshotPolicy(array $BindAutoSnapshotPolicy) 设置<p>默认绑定定期快照策略的可用区集合</p>
 * @method array getBackupDeleteDisk() 获取<p>默认执行被动销毁时快照备份的可用区集合</p>
 * @method void setBackupDeleteDisk(array $BackupDeleteDisk) 设置<p>默认执行被动销毁时快照备份的可用区集合</p>
 */
class ModifyDiskSecurityConfigurationsRequest extends AbstractModel
{
    /**
     * @var array <p>默认绑定定期快照策略的可用区集合</p>
     */
    public $BindAutoSnapshotPolicy;

    /**
     * @var array <p>默认执行被动销毁时快照备份的可用区集合</p>
     */
    public $BackupDeleteDisk;

    /**
     * @param array $BindAutoSnapshotPolicy <p>默认绑定定期快照策略的可用区集合</p>
     * @param array $BackupDeleteDisk <p>默认执行被动销毁时快照备份的可用区集合</p>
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
