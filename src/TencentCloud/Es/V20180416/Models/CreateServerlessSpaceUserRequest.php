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
namespace TencentCloud\Es\V20180416\Models;
use TencentCloud\Common\AbstractModel;

/**
 * CreateServerlessSpaceUser请求参数结构体
 *
 * @method string getSpaceId() 获取<p>空间的ID</p>
 * @method void setSpaceId(string $SpaceId) 设置<p>空间的ID</p>
 * @method string getUsername() 获取<p>创建索引的用户名</p>
 * @method void setUsername(string $Username) 设置<p>创建索引的用户名</p>
 * @method string getPassword() 获取<p>创建索引的密码</p>
 * @method void setPassword(string $Password) 设置<p>创建索引的密码</p>
 * @method integer getPrivilegeType() 获取<p>索引权限</p>
 * @method void setPrivilegeType(integer $PrivilegeType) 设置<p>索引权限</p>
 * @method integer getRoleType() 获取<p>子用户角色类型</p><p>枚举值：</p><ul><li>0： 指定索引 / 部分索引（用户设置）</li><li>1： 所有索引（当前及未来创建的，用户设置）</li></ul>
 * @method void setRoleType(integer $RoleType) 设置<p>子用户角色类型</p><p>枚举值：</p><ul><li>0： 指定索引 / 部分索引（用户设置）</li><li>1： 所有索引（当前及未来创建的，用户设置）</li></ul>
 * @method array getIndicesScope() 获取<p>索引名称数组</p>
 * @method void setIndicesScope(array $IndicesScope) 设置<p>索引名称数组</p>
 */
class CreateServerlessSpaceUserRequest extends AbstractModel
{
    /**
     * @var string <p>空间的ID</p>
     */
    public $SpaceId;

    /**
     * @var string <p>创建索引的用户名</p>
     */
    public $Username;

    /**
     * @var string <p>创建索引的密码</p>
     */
    public $Password;

    /**
     * @var integer <p>索引权限</p>
     */
    public $PrivilegeType;

    /**
     * @var integer <p>子用户角色类型</p><p>枚举值：</p><ul><li>0： 指定索引 / 部分索引（用户设置）</li><li>1： 所有索引（当前及未来创建的，用户设置）</li></ul>
     */
    public $RoleType;

    /**
     * @var array <p>索引名称数组</p>
     */
    public $IndicesScope;

    /**
     * @param string $SpaceId <p>空间的ID</p>
     * @param string $Username <p>创建索引的用户名</p>
     * @param string $Password <p>创建索引的密码</p>
     * @param integer $PrivilegeType <p>索引权限</p>
     * @param integer $RoleType <p>子用户角色类型</p><p>枚举值：</p><ul><li>0： 指定索引 / 部分索引（用户设置）</li><li>1： 所有索引（当前及未来创建的，用户设置）</li></ul>
     * @param array $IndicesScope <p>索引名称数组</p>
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
        if (array_key_exists("SpaceId",$param) and $param["SpaceId"] !== null) {
            $this->SpaceId = $param["SpaceId"];
        }

        if (array_key_exists("Username",$param) and $param["Username"] !== null) {
            $this->Username = $param["Username"];
        }

        if (array_key_exists("Password",$param) and $param["Password"] !== null) {
            $this->Password = $param["Password"];
        }

        if (array_key_exists("PrivilegeType",$param) and $param["PrivilegeType"] !== null) {
            $this->PrivilegeType = $param["PrivilegeType"];
        }

        if (array_key_exists("RoleType",$param) and $param["RoleType"] !== null) {
            $this->RoleType = $param["RoleType"];
        }

        if (array_key_exists("IndicesScope",$param) and $param["IndicesScope"] !== null) {
            $this->IndicesScope = $param["IndicesScope"];
        }
    }
}
