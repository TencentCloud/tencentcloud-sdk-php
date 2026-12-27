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
 * DB Custom 集群的组件信息
 *
 * @method string getAddonName() 获取<p>组件名称</p>
 * @method void setAddonName(string $AddonName) 设置<p>组件名称</p>
 * @method string getDisplayName() 获取<p>展示名称</p>
 * @method void setDisplayName(string $DisplayName) 设置<p>展示名称</p>
 * @method string getVersion() 获取<p>组件版本</p>
 * @method void setVersion(string $Version) 设置<p>组件版本</p>
 * @method string getDescription() 获取<p>组件描述</p>
 * @method void setDescription(string $Description) 设置<p>组件描述</p>
 * @method boolean getEnabled() 获取<p>启用状态</p><p>枚举值：</p><ul><li>true： 已启用</li><li>false： 未启用</li></ul>
 * @method void setEnabled(boolean $Enabled) 设置<p>启用状态</p><p>枚举值：</p><ul><li>true： 已启用</li><li>false： 未启用</li></ul>
 * @method boolean getApplied() 获取<p>下发状态</p><p>枚举值：</p><ul><li>true： 已下发至集群</li><li>false： 还未下发至集群</li></ul>
 * @method void setApplied(boolean $Applied) 设置<p>下发状态</p><p>枚举值：</p><ul><li>true： 已下发至集群</li><li>false： 还未下发至集群</li></ul>
 */
class DBCustomClusterAddon extends AbstractModel
{
    /**
     * @var string <p>组件名称</p>
     */
    public $AddonName;

    /**
     * @var string <p>展示名称</p>
     */
    public $DisplayName;

    /**
     * @var string <p>组件版本</p>
     */
    public $Version;

    /**
     * @var string <p>组件描述</p>
     */
    public $Description;

    /**
     * @var boolean <p>启用状态</p><p>枚举值：</p><ul><li>true： 已启用</li><li>false： 未启用</li></ul>
     */
    public $Enabled;

    /**
     * @var boolean <p>下发状态</p><p>枚举值：</p><ul><li>true： 已下发至集群</li><li>false： 还未下发至集群</li></ul>
     */
    public $Applied;

    /**
     * @param string $AddonName <p>组件名称</p>
     * @param string $DisplayName <p>展示名称</p>
     * @param string $Version <p>组件版本</p>
     * @param string $Description <p>组件描述</p>
     * @param boolean $Enabled <p>启用状态</p><p>枚举值：</p><ul><li>true： 已启用</li><li>false： 未启用</li></ul>
     * @param boolean $Applied <p>下发状态</p><p>枚举值：</p><ul><li>true： 已下发至集群</li><li>false： 还未下发至集群</li></ul>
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

        if (array_key_exists("DisplayName",$param) and $param["DisplayName"] !== null) {
            $this->DisplayName = $param["DisplayName"];
        }

        if (array_key_exists("Version",$param) and $param["Version"] !== null) {
            $this->Version = $param["Version"];
        }

        if (array_key_exists("Description",$param) and $param["Description"] !== null) {
            $this->Description = $param["Description"];
        }

        if (array_key_exists("Enabled",$param) and $param["Enabled"] !== null) {
            $this->Enabled = $param["Enabled"];
        }

        if (array_key_exists("Applied",$param) and $param["Applied"] !== null) {
            $this->Applied = $param["Applied"];
        }
    }
}
