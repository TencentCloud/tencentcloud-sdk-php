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
 * 跨账号拉取配置
 *
 * @method string getUin() 获取跨账号拉取时，被拉取日志所属账号的主账号 Uin
 * @method void setUin(string $Uin) 设置跨账号拉取时，被拉取日志所属账号的主账号 Uin
 * @method string getRoleName() 获取跨账号拉取时使用的角色名称
 * @method void setRoleName(string $RoleName) 设置跨账号拉取时使用的角色名称
 * @method string getRoleArn() 获取角色 ARN
 * @method void setRoleArn(string $RoleArn) 设置角色 ARN
 * @method string getExternalId() 获取外部 ID
 * @method void setExternalId(string $ExternalId) 设置外部 ID
 */
class CrossAccountConfig extends AbstractModel
{
    /**
     * @var string 跨账号拉取时，被拉取日志所属账号的主账号 Uin
     */
    public $Uin;

    /**
     * @var string 跨账号拉取时使用的角色名称
     */
    public $RoleName;

    /**
     * @var string 角色 ARN
     */
    public $RoleArn;

    /**
     * @var string 外部 ID
     */
    public $ExternalId;

    /**
     * @param string $Uin 跨账号拉取时，被拉取日志所属账号的主账号 Uin
     * @param string $RoleName 跨账号拉取时使用的角色名称
     * @param string $RoleArn 角色 ARN
     * @param string $ExternalId 外部 ID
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
        if (array_key_exists("Uin",$param) and $param["Uin"] !== null) {
            $this->Uin = $param["Uin"];
        }

        if (array_key_exists("RoleName",$param) and $param["RoleName"] !== null) {
            $this->RoleName = $param["RoleName"];
        }

        if (array_key_exists("RoleArn",$param) and $param["RoleArn"] !== null) {
            $this->RoleArn = $param["RoleArn"];
        }

        if (array_key_exists("ExternalId",$param) and $param["ExternalId"] !== null) {
            $this->ExternalId = $param["ExternalId"];
        }
    }
}
