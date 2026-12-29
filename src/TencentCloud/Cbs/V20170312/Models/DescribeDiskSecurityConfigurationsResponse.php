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
 * DescribeDiskSecurityConfigurations返回参数结构体
 *
 * @method array getBindAutoSnapshotPolicy() 获取默认绑定定期快照策略的可用区集合
 * @method void setBindAutoSnapshotPolicy(array $BindAutoSnapshotPolicy) 设置默认绑定定期快照策略的可用区集合
 * @method array getBackupDeleteDisk() 获取默认执行被动销毁时快照备份的可用区集合
 * @method void setBackupDeleteDisk(array $BackupDeleteDisk) 设置默认执行被动销毁时快照备份的可用区集合
 * @method string getRequestId() 获取唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 * @method void setRequestId(string $RequestId) 设置唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 */
class DescribeDiskSecurityConfigurationsResponse extends AbstractModel
{
    /**
     * @var array 默认绑定定期快照策略的可用区集合
     */
    public $BindAutoSnapshotPolicy;

    /**
     * @var array 默认执行被动销毁时快照备份的可用区集合
     */
    public $BackupDeleteDisk;

    /**
     * @var string 唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
     */
    public $RequestId;

    /**
     * @param array $BindAutoSnapshotPolicy 默认绑定定期快照策略的可用区集合
     * @param array $BackupDeleteDisk 默认执行被动销毁时快照备份的可用区集合
     * @param string $RequestId 唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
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

        if (array_key_exists("RequestId",$param) and $param["RequestId"] !== null) {
            $this->RequestId = $param["RequestId"];
        }
    }
}
