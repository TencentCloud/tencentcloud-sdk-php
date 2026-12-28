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
namespace TencentCloud\Cwp\V20180228\Models;
use TencentCloud\Common\AbstractModel;

/**
 * DescribeRaspAutoOpenConfig返回参数结构体
 *
 * @method integer getHostSwitch() 获取<p>主机资产自动开启 0:关闭 1:开启</p><p>枚举值：</p><ul><li>0： 关闭</li><li>1： 开启</li></ul>
 * @method void setHostSwitch(integer $HostSwitch) 设置<p>主机资产自动开启 0:关闭 1:开启</p><p>枚举值：</p><ul><li>0： 关闭</li><li>1： 开启</li></ul>
 * @method integer getContainerSwitch() 获取<p>容器资产(容器主机节点+超级节点)自动开启 0:关闭 1:开启</p><p>枚举值：</p><ul><li>0： 关闭</li><li>1： 开启</li></ul>
 * @method void setContainerSwitch(integer $ContainerSwitch) 设置<p>容器资产(容器主机节点+超级节点)自动开启 0:关闭 1:开启</p><p>枚举值：</p><ul><li>0： 关闭</li><li>1： 开启</li></ul>
 * @method RaspAutoOpenProtectionConfig getConfig() 获取<p>防护配置，未配置时为默认配置</p>
 * @method void setConfig(RaspAutoOpenProtectionConfig $Config) 设置<p>防护配置，未配置时为默认配置</p>
 * @method string getRequestId() 获取唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 * @method void setRequestId(string $RequestId) 设置唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 */
class DescribeRaspAutoOpenConfigResponse extends AbstractModel
{
    /**
     * @var integer <p>主机资产自动开启 0:关闭 1:开启</p><p>枚举值：</p><ul><li>0： 关闭</li><li>1： 开启</li></ul>
     */
    public $HostSwitch;

    /**
     * @var integer <p>容器资产(容器主机节点+超级节点)自动开启 0:关闭 1:开启</p><p>枚举值：</p><ul><li>0： 关闭</li><li>1： 开启</li></ul>
     */
    public $ContainerSwitch;

    /**
     * @var RaspAutoOpenProtectionConfig <p>防护配置，未配置时为默认配置</p>
     */
    public $Config;

    /**
     * @var string 唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
     */
    public $RequestId;

    /**
     * @param integer $HostSwitch <p>主机资产自动开启 0:关闭 1:开启</p><p>枚举值：</p><ul><li>0： 关闭</li><li>1： 开启</li></ul>
     * @param integer $ContainerSwitch <p>容器资产(容器主机节点+超级节点)自动开启 0:关闭 1:开启</p><p>枚举值：</p><ul><li>0： 关闭</li><li>1： 开启</li></ul>
     * @param RaspAutoOpenProtectionConfig $Config <p>防护配置，未配置时为默认配置</p>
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
        if (array_key_exists("HostSwitch",$param) and $param["HostSwitch"] !== null) {
            $this->HostSwitch = $param["HostSwitch"];
        }

        if (array_key_exists("ContainerSwitch",$param) and $param["ContainerSwitch"] !== null) {
            $this->ContainerSwitch = $param["ContainerSwitch"];
        }

        if (array_key_exists("Config",$param) and $param["Config"] !== null) {
            $this->Config = new RaspAutoOpenProtectionConfig();
            $this->Config->deserialize($param["Config"]);
        }

        if (array_key_exists("RequestId",$param) and $param["RequestId"] !== null) {
            $this->RequestId = $param["RequestId"];
        }
    }
}
