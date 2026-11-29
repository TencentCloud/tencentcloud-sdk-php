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
 * 权限授予项（对齐 platform_business.UserEntityPermission{Subject + Entity + Permission}）
 *
 * @method string getPrincipalUin() 获取必填，用户UIN或用户组ID，max_len=64
 * @method void setPrincipalUin(string $PrincipalUin) 设置必填，用户UIN或用户组ID，max_len=64
 * @method string getPrincipalType() 获取必填，参考 web_standard_enum.proto -> PrincipalType（User / Group / Owner）
 * @method void setPrincipalType(string $PrincipalType) 设置必填，参考 web_standard_enum.proto -> PrincipalType（User / Group / Owner）
 * @method string getEntityId() 获取必填，实体ID，max_len=128
 * @method void setEntityId(string $EntityId) 设置必填，实体ID，max_len=128
 * @method string getEntityType() 获取必填，实体类型，参考 ListEntityTypeMetas 返回值为准
 * @method void setEntityType(string $EntityType) 设置必填，实体类型，参考 ListEntityTypeMetas 返回值为准
 * @method string getPermission() 获取必填，参考 web_standard_enum.proto -> PermissionType（MANAGE / EDIT / RUN / VIEW / USE）
 * @method void setPermission(string $Permission) 设置必填，参考 web_standard_enum.proto -> PermissionType（MANAGE / EDIT / RUN / VIEW / USE）
 */
class PermissionGrantItem extends AbstractModel
{
    /**
     * @var string 必填，用户UIN或用户组ID，max_len=64
     */
    public $PrincipalUin;

    /**
     * @var string 必填，参考 web_standard_enum.proto -> PrincipalType（User / Group / Owner）
     */
    public $PrincipalType;

    /**
     * @var string 必填，实体ID，max_len=128
     */
    public $EntityId;

    /**
     * @var string 必填，实体类型，参考 ListEntityTypeMetas 返回值为准
     */
    public $EntityType;

    /**
     * @var string 必填，参考 web_standard_enum.proto -> PermissionType（MANAGE / EDIT / RUN / VIEW / USE）
     */
    public $Permission;

    /**
     * @param string $PrincipalUin 必填，用户UIN或用户组ID，max_len=64
     * @param string $PrincipalType 必填，参考 web_standard_enum.proto -> PrincipalType（User / Group / Owner）
     * @param string $EntityId 必填，实体ID，max_len=128
     * @param string $EntityType 必填，实体类型，参考 ListEntityTypeMetas 返回值为准
     * @param string $Permission 必填，参考 web_standard_enum.proto -> PermissionType（MANAGE / EDIT / RUN / VIEW / USE）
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

        if (array_key_exists("EntityId",$param) and $param["EntityId"] !== null) {
            $this->EntityId = $param["EntityId"];
        }

        if (array_key_exists("EntityType",$param) and $param["EntityType"] !== null) {
            $this->EntityType = $param["EntityType"];
        }

        if (array_key_exists("Permission",$param) and $param["Permission"] !== null) {
            $this->Permission = $param["Permission"];
        }
    }
}
