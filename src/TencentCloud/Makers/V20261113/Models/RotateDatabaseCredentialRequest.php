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
 * RotateDatabaseCredential请求参数结构体
 *
 * @method string getZoneId() 获取<p>工作空间 ID，必须属于当前账号。</p>
 * @method void setZoneId(string $ZoneId) 设置<p>工作空间 ID，必须属于当前账号。</p>
 * @method string getDatabaseId() 获取<p>平台托管 PostgreSQL 的库 ID。库必须处于 READY 状态。</p>
 * @method void setDatabaseId(string $DatabaseId) 设置<p>平台托管 PostgreSQL 的库 ID。库必须处于 READY 状态。</p>
 * @method string getCredentialType() 获取<p>PUBLISHABLE_KEY：只轮换 PublishableKey；SECRET_KEY：只轮换 SecretKey；ALL：同时轮换两把。无默认值。</p>
 * @method void setCredentialType(string $CredentialType) 设置<p>PUBLISHABLE_KEY：只轮换 PublishableKey；SECRET_KEY：只轮换 SecretKey；ALL：同时轮换两把。无默认值。</p>
 */
class RotateDatabaseCredentialRequest extends AbstractModel
{
    /**
     * @var string <p>工作空间 ID，必须属于当前账号。</p>
     */
    public $ZoneId;

    /**
     * @var string <p>平台托管 PostgreSQL 的库 ID。库必须处于 READY 状态。</p>
     */
    public $DatabaseId;

    /**
     * @var string <p>PUBLISHABLE_KEY：只轮换 PublishableKey；SECRET_KEY：只轮换 SecretKey；ALL：同时轮换两把。无默认值。</p>
     */
    public $CredentialType;

    /**
     * @param string $ZoneId <p>工作空间 ID，必须属于当前账号。</p>
     * @param string $DatabaseId <p>平台托管 PostgreSQL 的库 ID。库必须处于 READY 状态。</p>
     * @param string $CredentialType <p>PUBLISHABLE_KEY：只轮换 PublishableKey；SECRET_KEY：只轮换 SecretKey；ALL：同时轮换两把。无默认值。</p>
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

        if (array_key_exists("DatabaseId",$param) and $param["DatabaseId"] !== null) {
            $this->DatabaseId = $param["DatabaseId"];
        }

        if (array_key_exists("CredentialType",$param) and $param["CredentialType"] !== null) {
            $this->CredentialType = $param["CredentialType"];
        }
    }
}
