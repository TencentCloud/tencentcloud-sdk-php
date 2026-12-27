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
 * ModifyDBCustomClusterAddon请求参数结构体
 *
 * @method string getClusterId() 获取<p>集群 ID</p>
 * @method void setClusterId(string $ClusterId) 设置<p>集群 ID</p>
 * @method string getAddonName() 获取<p>组件名称</p>
 * @method void setAddonName(string $AddonName) 设置<p>组件名称</p>
 * @method boolean getEnabled() 获取<p>启用或禁用组件功能</p><p>枚举值：</p><ul><li>true： 启用</li><li>false： 禁用</li></ul>
 * @method void setEnabled(boolean $Enabled) 设置<p>启用或禁用组件功能</p><p>枚举值：</p><ul><li>true： 启用</li><li>false： 禁用</li></ul>
 * @method string getAddonConfig() 获取<p>组件配置</p><p>需要填写完整的 Json 文本，如果需要清空规则，则直接传 &quot;{}&quot;。</p>
 * @method void setAddonConfig(string $AddonConfig) 设置<p>组件配置</p><p>需要填写完整的 Json 文本，如果需要清空规则，则直接传 &quot;{}&quot;。</p>
 */
class ModifyDBCustomClusterAddonRequest extends AbstractModel
{
    /**
     * @var string <p>集群 ID</p>
     */
    public $ClusterId;

    /**
     * @var string <p>组件名称</p>
     */
    public $AddonName;

    /**
     * @var boolean <p>启用或禁用组件功能</p><p>枚举值：</p><ul><li>true： 启用</li><li>false： 禁用</li></ul>
     */
    public $Enabled;

    /**
     * @var string <p>组件配置</p><p>需要填写完整的 Json 文本，如果需要清空规则，则直接传 &quot;{}&quot;。</p>
     */
    public $AddonConfig;

    /**
     * @param string $ClusterId <p>集群 ID</p>
     * @param string $AddonName <p>组件名称</p>
     * @param boolean $Enabled <p>启用或禁用组件功能</p><p>枚举值：</p><ul><li>true： 启用</li><li>false： 禁用</li></ul>
     * @param string $AddonConfig <p>组件配置</p><p>需要填写完整的 Json 文本，如果需要清空规则，则直接传 &quot;{}&quot;。</p>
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
        if (array_key_exists("ClusterId",$param) and $param["ClusterId"] !== null) {
            $this->ClusterId = $param["ClusterId"];
        }

        if (array_key_exists("AddonName",$param) and $param["AddonName"] !== null) {
            $this->AddonName = $param["AddonName"];
        }

        if (array_key_exists("Enabled",$param) and $param["Enabled"] !== null) {
            $this->Enabled = $param["Enabled"];
        }

        if (array_key_exists("AddonConfig",$param) and $param["AddonConfig"] !== null) {
            $this->AddonConfig = $param["AddonConfig"];
        }
    }
}
