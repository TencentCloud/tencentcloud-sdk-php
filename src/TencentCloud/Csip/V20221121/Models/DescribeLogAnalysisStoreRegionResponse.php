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
namespace TencentCloud\Csip\V20221121\Models;
use TencentCloud\Common\AbstractModel;

/**
 * DescribeLogAnalysisStoreRegion返回参数结构体
 *
 * @method string getStoreRegion() 获取<p>存储地域</p>
 * @method void setStoreRegion(string $StoreRegion) 设置<p>存储地域</p>
 * @method boolean getAllowedChangeRegion() 获取<p>是否允许变更</p>
 * @method void setAllowedChangeRegion(boolean $AllowedChangeRegion) 设置<p>是否允许变更</p>
 * @method boolean getChangePending() 获取<p>是否变更中</p>
 * @method void setChangePending(boolean $ChangePending) 设置<p>是否变更中</p>
 * @method string getNextChangeTime() 获取<p>下次允许变更时间</p>
 * @method void setNextChangeTime(string $NextChangeTime) 设置<p>下次允许变更时间</p>
 * @method string getBackupExpireTime() 获取<p>备份过期时间</p>
 * @method void setBackupExpireTime(string $BackupExpireTime) 设置<p>备份过期时间</p>
 * @method string getRequestId() 获取唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 * @method void setRequestId(string $RequestId) 设置唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 */
class DescribeLogAnalysisStoreRegionResponse extends AbstractModel
{
    /**
     * @var string <p>存储地域</p>
     */
    public $StoreRegion;

    /**
     * @var boolean <p>是否允许变更</p>
     */
    public $AllowedChangeRegion;

    /**
     * @var boolean <p>是否变更中</p>
     */
    public $ChangePending;

    /**
     * @var string <p>下次允许变更时间</p>
     */
    public $NextChangeTime;

    /**
     * @var string <p>备份过期时间</p>
     */
    public $BackupExpireTime;

    /**
     * @var string 唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
     */
    public $RequestId;

    /**
     * @param string $StoreRegion <p>存储地域</p>
     * @param boolean $AllowedChangeRegion <p>是否允许变更</p>
     * @param boolean $ChangePending <p>是否变更中</p>
     * @param string $NextChangeTime <p>下次允许变更时间</p>
     * @param string $BackupExpireTime <p>备份过期时间</p>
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
        if (array_key_exists("StoreRegion",$param) and $param["StoreRegion"] !== null) {
            $this->StoreRegion = $param["StoreRegion"];
        }

        if (array_key_exists("AllowedChangeRegion",$param) and $param["AllowedChangeRegion"] !== null) {
            $this->AllowedChangeRegion = $param["AllowedChangeRegion"];
        }

        if (array_key_exists("ChangePending",$param) and $param["ChangePending"] !== null) {
            $this->ChangePending = $param["ChangePending"];
        }

        if (array_key_exists("NextChangeTime",$param) and $param["NextChangeTime"] !== null) {
            $this->NextChangeTime = $param["NextChangeTime"];
        }

        if (array_key_exists("BackupExpireTime",$param) and $param["BackupExpireTime"] !== null) {
            $this->BackupExpireTime = $param["BackupExpireTime"];
        }

        if (array_key_exists("RequestId",$param) and $param["RequestId"] !== null) {
            $this->RequestId = $param["RequestId"];
        }
    }
}
