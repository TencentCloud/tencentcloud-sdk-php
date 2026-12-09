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
 * ExecuteDatabaseStatement请求参数结构体
 *
 * @method string getDatabaseId() 获取<p>平台托管 PostgreSQL 的库 ID，数据库必须处于 READY 状态。</p>
 * @method void setDatabaseId(string $DatabaseId) 设置<p>平台托管 PostgreSQL 的库 ID，数据库必须处于 READY 状态。</p>
 * @method string getScope() 获取<p>仅支持 ADMIN，兼容历史小写 admin。</p>
 * @method void setScope(string $Scope) 设置<p>仅支持 ADMIN，兼容历史小写 admin。</p>
 * @method string getSQL() 获取<p>待执行 SQL，最长 10000 字符；控制台代执行，每条 15 秒、最多返回 200 行。</p>
 * @method void setSQL(string $SQL) 设置<p>待执行 SQL，最长 10000 字符；控制台代执行，每条 15 秒、最多返回 200 行。</p>
 * @method string getParameters() 获取<p>绑定参数，JSON 数组字符串。使用时仅允许一条 SQL。</p>
 * @method void setParameters(string $Parameters) 设置<p>绑定参数，JSON 数组字符串。使用时仅允许一条 SQL。</p>
 * @method string getZoneId() 获取<p>工作空间 ID，必须属于当前账号。</p>
 * @method void setZoneId(string $ZoneId) 设置<p>工作空间 ID，必须属于当前账号。</p>
 */
class ExecuteDatabaseStatementRequest extends AbstractModel
{
    /**
     * @var string <p>平台托管 PostgreSQL 的库 ID，数据库必须处于 READY 状态。</p>
     */
    public $DatabaseId;

    /**
     * @var string <p>仅支持 ADMIN，兼容历史小写 admin。</p>
     */
    public $Scope;

    /**
     * @var string <p>待执行 SQL，最长 10000 字符；控制台代执行，每条 15 秒、最多返回 200 行。</p>
     */
    public $SQL;

    /**
     * @var string <p>绑定参数，JSON 数组字符串。使用时仅允许一条 SQL。</p>
     */
    public $Parameters;

    /**
     * @var string <p>工作空间 ID，必须属于当前账号。</p>
     */
    public $ZoneId;

    /**
     * @param string $DatabaseId <p>平台托管 PostgreSQL 的库 ID，数据库必须处于 READY 状态。</p>
     * @param string $Scope <p>仅支持 ADMIN，兼容历史小写 admin。</p>
     * @param string $SQL <p>待执行 SQL，最长 10000 字符；控制台代执行，每条 15 秒、最多返回 200 行。</p>
     * @param string $Parameters <p>绑定参数，JSON 数组字符串。使用时仅允许一条 SQL。</p>
     * @param string $ZoneId <p>工作空间 ID，必须属于当前账号。</p>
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
        if (array_key_exists("DatabaseId",$param) and $param["DatabaseId"] !== null) {
            $this->DatabaseId = $param["DatabaseId"];
        }

        if (array_key_exists("Scope",$param) and $param["Scope"] !== null) {
            $this->Scope = $param["Scope"];
        }

        if (array_key_exists("SQL",$param) and $param["SQL"] !== null) {
            $this->SQL = $param["SQL"];
        }

        if (array_key_exists("Parameters",$param) and $param["Parameters"] !== null) {
            $this->Parameters = $param["Parameters"];
        }

        if (array_key_exists("ZoneId",$param) and $param["ZoneId"] !== null) {
            $this->ZoneId = $param["ZoneId"];
        }
    }
}
