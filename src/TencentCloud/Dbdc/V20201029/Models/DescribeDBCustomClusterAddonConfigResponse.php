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
namespace TencentCloud\Dbdc\V20201029\Models;
use TencentCloud\Common\AbstractModel;

/**
 * DescribeDBCustomClusterAddonConfig返回参数结构体
 *
 * @method string getAddonName() 获取<p>组件名称</p>
 * @method void setAddonName(string $AddonName) 设置<p>组件名称</p>
 * @method string getAddonConfig() 获取<p>组件配置</p>
 * @method void setAddonConfig(string $AddonConfig) 设置<p>组件配置</p>
 * @method string getVersion() 获取<p>组件版本号</p>
 * @method void setVersion(string $Version) 设置<p>组件版本号</p>
 * @method boolean getEnabled() 获取<p>组件启用状态</p><p>枚举值：</p><ul><li>true： 已启用</li><li>false： 未启用</li></ul>
 * @method void setEnabled(boolean $Enabled) 设置<p>组件启用状态</p><p>枚举值：</p><ul><li>true： 已启用</li><li>false： 未启用</li></ul>
 * @method boolean getApplied() 获取<p>配置下发状态</p><p>枚举值：</p><ul><li>true： 已下发</li><li>false： 下发中</li></ul>
 * @method void setApplied(boolean $Applied) 设置<p>配置下发状态</p><p>枚举值：</p><ul><li>true： 已下发</li><li>false： 下发中</li></ul>
 * @method string getRequestId() 获取唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 * @method void setRequestId(string $RequestId) 设置唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 */
class DescribeDBCustomClusterAddonConfigResponse extends AbstractModel
{
    /**
     * @var string <p>组件名称</p>
     */
    public $AddonName;

    /**
     * @var string <p>组件配置</p>
     */
    public $AddonConfig;

    /**
     * @var string <p>组件版本号</p>
     */
    public $Version;

    /**
     * @var boolean <p>组件启用状态</p><p>枚举值：</p><ul><li>true： 已启用</li><li>false： 未启用</li></ul>
     */
    public $Enabled;

    /**
     * @var boolean <p>配置下发状态</p><p>枚举值：</p><ul><li>true： 已下发</li><li>false： 下发中</li></ul>
     */
    public $Applied;

    /**
     * @var string 唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
     */
    public $RequestId;

    /**
     * @param string $AddonName <p>组件名称</p>
     * @param string $AddonConfig <p>组件配置</p>
     * @param string $Version <p>组件版本号</p>
     * @param boolean $Enabled <p>组件启用状态</p><p>枚举值：</p><ul><li>true： 已启用</li><li>false： 未启用</li></ul>
     * @param boolean $Applied <p>配置下发状态</p><p>枚举值：</p><ul><li>true： 已下发</li><li>false： 下发中</li></ul>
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
        if (array_key_exists("AddonName",$param) and $param["AddonName"] !== null) {
            $this->AddonName = $param["AddonName"];
        }

        if (array_key_exists("AddonConfig",$param) and $param["AddonConfig"] !== null) {
            $this->AddonConfig = $param["AddonConfig"];
        }

        if (array_key_exists("Version",$param) and $param["Version"] !== null) {
            $this->Version = $param["Version"];
        }

        if (array_key_exists("Enabled",$param) and $param["Enabled"] !== null) {
            $this->Enabled = $param["Enabled"];
        }

        if (array_key_exists("Applied",$param) and $param["Applied"] !== null) {
            $this->Applied = $param["Applied"];
        }

        if (array_key_exists("RequestId",$param) and $param["RequestId"] !== null) {
            $this->RequestId = $param["RequestId"];
        }
    }
}
