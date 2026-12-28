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
 * ModifyRaspAutoOpenConfig请求参数结构体
 *
 * @method integer getHostSwitch() 获取<p>主机资产自动开启 0:关闭 1:开启</p><p>枚举值：</p><ul><li>0： 关闭</li><li>1： 开启</li></ul><p>默认值：0</p>
 * @method void setHostSwitch(integer $HostSwitch) 设置<p>主机资产自动开启 0:关闭 1:开启</p><p>枚举值：</p><ul><li>0： 关闭</li><li>1： 开启</li></ul><p>默认值：0</p>
 * @method integer getContainerSwitch() 获取<p>容器资产自动开启 0:关闭 1:开启</p><p>枚举值：</p><ul><li>0： 关闭</li><li>1： 开启</li></ul><p>默认值：0</p>
 * @method void setContainerSwitch(integer $ContainerSwitch) 设置<p>容器资产自动开启 0:关闭 1:开启</p><p>枚举值：</p><ul><li>0： 关闭</li><li>1： 开启</li></ul><p>默认值：0</p>
 * @method RaspAutoOpenProtectionConfig getConfig() 获取<p>防护配置</p>
 * @method void setConfig(RaspAutoOpenProtectionConfig $Config) 设置<p>防护配置</p>
 */
class ModifyRaspAutoOpenConfigRequest extends AbstractModel
{
    /**
     * @var integer <p>主机资产自动开启 0:关闭 1:开启</p><p>枚举值：</p><ul><li>0： 关闭</li><li>1： 开启</li></ul><p>默认值：0</p>
     */
    public $HostSwitch;

    /**
     * @var integer <p>容器资产自动开启 0:关闭 1:开启</p><p>枚举值：</p><ul><li>0： 关闭</li><li>1： 开启</li></ul><p>默认值：0</p>
     */
    public $ContainerSwitch;

    /**
     * @var RaspAutoOpenProtectionConfig <p>防护配置</p>
     */
    public $Config;

    /**
     * @param integer $HostSwitch <p>主机资产自动开启 0:关闭 1:开启</p><p>枚举值：</p><ul><li>0： 关闭</li><li>1： 开启</li></ul><p>默认值：0</p>
     * @param integer $ContainerSwitch <p>容器资产自动开启 0:关闭 1:开启</p><p>枚举值：</p><ul><li>0： 关闭</li><li>1： 开启</li></ul><p>默认值：0</p>
     * @param RaspAutoOpenProtectionConfig $Config <p>防护配置</p>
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
    }
}
