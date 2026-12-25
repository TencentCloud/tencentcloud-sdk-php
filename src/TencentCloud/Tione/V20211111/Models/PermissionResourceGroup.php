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
namespace TencentCloud\Tione\V20211111\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 有权限的资源组
 *
 * @method string getResourceGroupId() 获取资源组id
 * @method void setResourceGroupId(string $ResourceGroupId) 设置资源组id
 * @method boolean getSpaceEditEnabled() 获取是否开启空间内编辑
 * @method void setSpaceEditEnabled(boolean $SpaceEditEnabled) 设置是否开启空间内编辑
 */
class PermissionResourceGroup extends AbstractModel
{
    /**
     * @var string 资源组id
     */
    public $ResourceGroupId;

    /**
     * @var boolean 是否开启空间内编辑
     */
    public $SpaceEditEnabled;

    /**
     * @param string $ResourceGroupId 资源组id
     * @param boolean $SpaceEditEnabled 是否开启空间内编辑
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
        if (array_key_exists("ResourceGroupId",$param) and $param["ResourceGroupId"] !== null) {
            $this->ResourceGroupId = $param["ResourceGroupId"];
        }

        if (array_key_exists("SpaceEditEnabled",$param) and $param["SpaceEditEnabled"] !== null) {
            $this->SpaceEditEnabled = $param["SpaceEditEnabled"];
        }
    }
}
