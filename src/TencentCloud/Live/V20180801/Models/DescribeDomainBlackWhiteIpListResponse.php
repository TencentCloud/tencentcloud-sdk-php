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
namespace TencentCloud\Live\V20180801\Models;
use TencentCloud\Common\AbstractModel;

/**
 * DescribeDomainBlackWhiteIpList返回参数结构体
 *
 * @method integer getType() 获取黑白名单标识。
1: 白名单。
2: 黑名单。
 * @method void setType(integer $Type) 设置黑白名单标识。
1: 白名单。
2: 黑名单。
 * @method string getIps() 获取ip、ip段，逗号分隔。为空标识未配置。
 * @method void setIps(string $Ips) 设置ip、ip段，逗号分隔。为空标识未配置。
 * @method string getAction() 获取调度状态：
open 表示打开。
stop 表示关闭。
 * @method void setAction(string $Action) 设置调度状态：
open 表示打开。
stop 表示关闭。
 * @method string getStatus() 获取配置状态：
on 表示开启状态。
opening 表示正在开启。
stopping 表示正在关闭。
off 表示关闭状态。
 * @method void setStatus(string $Status) 设置配置状态：
on 表示开启状态。
opening 表示正在开启。
stopping 表示正在关闭。
off 表示关闭状态。
 * @method string getRequestId() 获取唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 * @method void setRequestId(string $RequestId) 设置唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 */
class DescribeDomainBlackWhiteIpListResponse extends AbstractModel
{
    /**
     * @var integer 黑白名单标识。
1: 白名单。
2: 黑名单。
     */
    public $Type;

    /**
     * @var string ip、ip段，逗号分隔。为空标识未配置。
     */
    public $Ips;

    /**
     * @var string 调度状态：
open 表示打开。
stop 表示关闭。
     */
    public $Action;

    /**
     * @var string 配置状态：
on 表示开启状态。
opening 表示正在开启。
stopping 表示正在关闭。
off 表示关闭状态。
     */
    public $Status;

    /**
     * @var string 唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
     */
    public $RequestId;

    /**
     * @param integer $Type 黑白名单标识。
1: 白名单。
2: 黑名单。
     * @param string $Ips ip、ip段，逗号分隔。为空标识未配置。
     * @param string $Action 调度状态：
open 表示打开。
stop 表示关闭。
     * @param string $Status 配置状态：
on 表示开启状态。
opening 表示正在开启。
stopping 表示正在关闭。
off 表示关闭状态。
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
        if (array_key_exists("Type",$param) and $param["Type"] !== null) {
            $this->Type = $param["Type"];
        }

        if (array_key_exists("Ips",$param) and $param["Ips"] !== null) {
            $this->Ips = $param["Ips"];
        }

        if (array_key_exists("Action",$param) and $param["Action"] !== null) {
            $this->Action = $param["Action"];
        }

        if (array_key_exists("Status",$param) and $param["Status"] !== null) {
            $this->Status = $param["Status"];
        }

        if (array_key_exists("RequestId",$param) and $param["RequestId"] !== null) {
            $this->RequestId = $param["RequestId"];
        }
    }
}
