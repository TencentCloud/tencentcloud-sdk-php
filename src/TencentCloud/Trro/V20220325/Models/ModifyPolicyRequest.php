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
namespace TencentCloud\Trro\V20220325\Models;
use TencentCloud\Common\AbstractModel;

/**
 * ModifyPolicy请求参数结构体
 *
 * @method string getProjectId() 获取<p>修改权限配置的项目ID</p>
 * @method void setProjectId(string $ProjectId) 设置<p>修改权限配置的项目ID</p>
 * @method string getRemoteDeviceId() 获取<p>修改权限配置的远端设备ID</p>
 * @method void setRemoteDeviceId(string $RemoteDeviceId) 设置<p>修改权限配置的远端设备ID</p>
 * @method array getFieldDeviceIds() 获取<p>权限修改涉及的现场设备ID数组</p>
 * @method void setFieldDeviceIds(array $FieldDeviceIds) 设置<p>权限修改涉及的现场设备ID数组</p>
 * @method string getPolicyMode() 获取<p>修改的目标权限模式，black为黑名单，white为白名单</p>
 * @method void setPolicyMode(string $PolicyMode) 设置<p>修改的目标权限模式，black为黑名单，white为白名单</p>
 * @method string getModifyMode() 获取<p>修改模式</p><p>枚举值：</p><ul><li>add： 新增（添加现场设备关联）</li><li>remove： 删除（解除现场设备关联）</li><li>set： 更新（更新现场设备关联）</li></ul>
 * @method void setModifyMode(string $ModifyMode) 设置<p>修改模式</p><p>枚举值：</p><ul><li>add： 新增（添加现场设备关联）</li><li>remove： 删除（解除现场设备关联）</li><li>set： 更新（更新现场设备关联）</li></ul>
 */
class ModifyPolicyRequest extends AbstractModel
{
    /**
     * @var string <p>修改权限配置的项目ID</p>
     */
    public $ProjectId;

    /**
     * @var string <p>修改权限配置的远端设备ID</p>
     */
    public $RemoteDeviceId;

    /**
     * @var array <p>权限修改涉及的现场设备ID数组</p>
     */
    public $FieldDeviceIds;

    /**
     * @var string <p>修改的目标权限模式，black为黑名单，white为白名单</p>
     */
    public $PolicyMode;

    /**
     * @var string <p>修改模式</p><p>枚举值：</p><ul><li>add： 新增（添加现场设备关联）</li><li>remove： 删除（解除现场设备关联）</li><li>set： 更新（更新现场设备关联）</li></ul>
     */
    public $ModifyMode;

    /**
     * @param string $ProjectId <p>修改权限配置的项目ID</p>
     * @param string $RemoteDeviceId <p>修改权限配置的远端设备ID</p>
     * @param array $FieldDeviceIds <p>权限修改涉及的现场设备ID数组</p>
     * @param string $PolicyMode <p>修改的目标权限模式，black为黑名单，white为白名单</p>
     * @param string $ModifyMode <p>修改模式</p><p>枚举值：</p><ul><li>add： 新增（添加现场设备关联）</li><li>remove： 删除（解除现场设备关联）</li><li>set： 更新（更新现场设备关联）</li></ul>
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
        if (array_key_exists("ProjectId",$param) and $param["ProjectId"] !== null) {
            $this->ProjectId = $param["ProjectId"];
        }

        if (array_key_exists("RemoteDeviceId",$param) and $param["RemoteDeviceId"] !== null) {
            $this->RemoteDeviceId = $param["RemoteDeviceId"];
        }

        if (array_key_exists("FieldDeviceIds",$param) and $param["FieldDeviceIds"] !== null) {
            $this->FieldDeviceIds = $param["FieldDeviceIds"];
        }

        if (array_key_exists("PolicyMode",$param) and $param["PolicyMode"] !== null) {
            $this->PolicyMode = $param["PolicyMode"];
        }

        if (array_key_exists("ModifyMode",$param) and $param["ModifyMode"] !== null) {
            $this->ModifyMode = $param["ModifyMode"];
        }
    }
}
