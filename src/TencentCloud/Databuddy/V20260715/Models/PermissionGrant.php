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
namespace TencentCloud\Databuddy\V20260715\Models;
use TencentCloud\Common\AbstractModel;

/**
 * PermissionGrant 权限授予（OpenAPI 规范字段），对齐 OpenAPI 权限 Grant 标准化格式
 *
 * @method string getPrincipalUin() 获取用户UIN或用户组ID
 * @method void setPrincipalUin(string $PrincipalUin) 设置用户UIN或用户组ID
 * @method string getPrincipalType() 获取参考 web_standard_enum.proto -> PrincipalType（User / Group / Owner）
 * @method void setPrincipalType(string $PrincipalType) 设置参考 web_standard_enum.proto -> PrincipalType（User / Group / Owner）
 * @method string getPrincipalName() 获取用户名或用户组名
 * @method void setPrincipalName(string $PrincipalName) 设置用户名或用户组名
 * @method string getPermission() 获取参考 web_standard_enum.proto -> PermissionType（MANAGE / EDIT / RUN / VIEW / USE）
 * @method void setPermission(string $Permission) 设置参考 web_standard_enum.proto -> PermissionType（MANAGE / EDIT / RUN / VIEW / USE）
 * @method boolean getIsInherit() 获取是否继承自父级
 * @method void setIsInherit(boolean $IsInherit) 设置是否继承自父级
 * @method boolean getIsOwner() 获取是否是实体拥有者
 * @method void setIsOwner(boolean $IsOwner) 设置是否是实体拥有者
 * @method boolean getIsAdmin() 获取是否是系统管理员
 * @method void setIsAdmin(boolean $IsAdmin) 设置是否是系统管理员
 */
class PermissionGrant extends AbstractModel
{
    /**
     * @var string 用户UIN或用户组ID
     */
    public $PrincipalUin;

    /**
     * @var string 参考 web_standard_enum.proto -> PrincipalType（User / Group / Owner）
     */
    public $PrincipalType;

    /**
     * @var string 用户名或用户组名
     */
    public $PrincipalName;

    /**
     * @var string 参考 web_standard_enum.proto -> PermissionType（MANAGE / EDIT / RUN / VIEW / USE）
     */
    public $Permission;

    /**
     * @var boolean 是否继承自父级
     */
    public $IsInherit;

    /**
     * @var boolean 是否是实体拥有者
     */
    public $IsOwner;

    /**
     * @var boolean 是否是系统管理员
     */
    public $IsAdmin;

    /**
     * @param string $PrincipalUin 用户UIN或用户组ID
     * @param string $PrincipalType 参考 web_standard_enum.proto -> PrincipalType（User / Group / Owner）
     * @param string $PrincipalName 用户名或用户组名
     * @param string $Permission 参考 web_standard_enum.proto -> PermissionType（MANAGE / EDIT / RUN / VIEW / USE）
     * @param boolean $IsInherit 是否继承自父级
     * @param boolean $IsOwner 是否是实体拥有者
     * @param boolean $IsAdmin 是否是系统管理员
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
        if (array_key_exists("PrincipalUin",$param) and $param["PrincipalUin"] !== null) {
            $this->PrincipalUin = $param["PrincipalUin"];
        }

        if (array_key_exists("PrincipalType",$param) and $param["PrincipalType"] !== null) {
            $this->PrincipalType = $param["PrincipalType"];
        }

        if (array_key_exists("PrincipalName",$param) and $param["PrincipalName"] !== null) {
            $this->PrincipalName = $param["PrincipalName"];
        }

        if (array_key_exists("Permission",$param) and $param["Permission"] !== null) {
            $this->Permission = $param["Permission"];
        }

        if (array_key_exists("IsInherit",$param) and $param["IsInherit"] !== null) {
            $this->IsInherit = $param["IsInherit"];
        }

        if (array_key_exists("IsOwner",$param) and $param["IsOwner"] !== null) {
            $this->IsOwner = $param["IsOwner"];
        }

        if (array_key_exists("IsAdmin",$param) and $param["IsAdmin"] !== null) {
            $this->IsAdmin = $param["IsAdmin"];
        }
    }
}
