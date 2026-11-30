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
namespace TencentCloud\Makers\V20261113\Models;
use TencentCloud\Common\AbstractModel;

/**
 * CreateTenantToken请求参数结构体
 *
 * @method string getZoneId() 获取<p>Makers 站点 ID</p>
 * @method void setZoneId(string $ZoneId) 设置<p>Makers 站点 ID</p>
 * @method string getName() 获取<p>Token 名称，1 到 128 个字符</p>
 * @method void setName(string $Name) 设置<p>Token 名称，1 到 128 个字符</p>
 * @method string getTenantId() 获取<p>租户 ID，最长 64 个字符。子 Token 只能访问用同一 TenantId 创建的项目</p>
 * @method void setTenantId(string $TenantId) 设置<p>租户 ID，最长 64 个字符。子 Token 只能访问用同一 TenantId 创建的项目</p>
 * @method integer getExpired() 获取<p>有效期，从签发时起算</p><p>取值范围：[10, 315360000]</p><p>单位：秒</p>
 * @method void setExpired(integer $Expired) 设置<p>有效期，从签发时起算</p><p>取值范围：[10, 315360000]</p><p>单位：秒</p>
 */
class CreateTenantTokenRequest extends AbstractModel
{
    /**
     * @var string <p>Makers 站点 ID</p>
     */
    public $ZoneId;

    /**
     * @var string <p>Token 名称，1 到 128 个字符</p>
     */
    public $Name;

    /**
     * @var string <p>租户 ID，最长 64 个字符。子 Token 只能访问用同一 TenantId 创建的项目</p>
     */
    public $TenantId;

    /**
     * @var integer <p>有效期，从签发时起算</p><p>取值范围：[10, 315360000]</p><p>单位：秒</p>
     */
    public $Expired;

    /**
     * @param string $ZoneId <p>Makers 站点 ID</p>
     * @param string $Name <p>Token 名称，1 到 128 个字符</p>
     * @param string $TenantId <p>租户 ID，最长 64 个字符。子 Token 只能访问用同一 TenantId 创建的项目</p>
     * @param integer $Expired <p>有效期，从签发时起算</p><p>取值范围：[10, 315360000]</p><p>单位：秒</p>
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
        if (array_key_exists("ZoneId",$param) and $param["ZoneId"] !== null) {
            $this->ZoneId = $param["ZoneId"];
        }

        if (array_key_exists("Name",$param) and $param["Name"] !== null) {
            $this->Name = $param["Name"];
        }

        if (array_key_exists("TenantId",$param) and $param["TenantId"] !== null) {
            $this->TenantId = $param["TenantId"];
        }

        if (array_key_exists("Expired",$param) and $param["Expired"] !== null) {
            $this->Expired = $param["Expired"];
        }
    }
}
