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
 * DescribeLocalImageLastSyncTime返回参数结构体
 *
 * @method string getLastSyncTime() 获取<p>最后同步时间</p><p>参数格式：YYYY-MM-DD hh:mm:ss</p>
 * @method void setLastSyncTime(string $LastSyncTime) 设置<p>最后同步时间</p><p>参数格式：YYYY-MM-DD hh:mm:ss</p>
 * @method boolean getIsSyncing() 获取<p>是否同步中</p>
 * @method void setIsSyncing(boolean $IsSyncing) 设置<p>是否同步中</p>
 * @method string getRequestId() 获取唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 * @method void setRequestId(string $RequestId) 设置唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 */
class DescribeLocalImageLastSyncTimeResponse extends AbstractModel
{
    /**
     * @var string <p>最后同步时间</p><p>参数格式：YYYY-MM-DD hh:mm:ss</p>
     */
    public $LastSyncTime;

    /**
     * @var boolean <p>是否同步中</p>
     */
    public $IsSyncing;

    /**
     * @var string 唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
     */
    public $RequestId;

    /**
     * @param string $LastSyncTime <p>最后同步时间</p><p>参数格式：YYYY-MM-DD hh:mm:ss</p>
     * @param boolean $IsSyncing <p>是否同步中</p>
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
        if (array_key_exists("LastSyncTime",$param) and $param["LastSyncTime"] !== null) {
            $this->LastSyncTime = $param["LastSyncTime"];
        }

        if (array_key_exists("IsSyncing",$param) and $param["IsSyncing"] !== null) {
            $this->IsSyncing = $param["IsSyncing"];
        }

        if (array_key_exists("RequestId",$param) and $param["RequestId"] !== null) {
            $this->RequestId = $param["RequestId"];
        }
    }
}
