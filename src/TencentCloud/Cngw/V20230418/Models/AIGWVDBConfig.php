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
namespace TencentCloud\Cngw\V20230418\Models;
use TencentCloud\Common\AbstractModel;

/**
 * vdb 配置信息
 *
 * @method string getHost() 获取<p>请求地址</p>
 * @method void setHost(string $Host) 设置<p>请求地址</p>
 * @method string getApiKey() 获取<p>API key</p>
 * @method void setApiKey(string $ApiKey) 设置<p>API key</p>
 * @method string getDatabase() 获取<p>vdb 数据库</p>
 * @method void setDatabase(string $Database) 设置<p>vdb 数据库</p>
 * @method string getAccount() 获取<p>vdb 账号</p>
 * @method void setAccount(string $Account) 设置<p>vdb 账号</p>
 * @method string getType() 获取<p>向量数据库类型</p><p>枚举值：</p><ul><li>ExternalVDB： 固定为外部VDB集群</li></ul>
 * @method void setType(string $Type) 设置<p>向量数据库类型</p><p>枚举值：</p><ul><li>ExternalVDB： 固定为外部VDB集群</li></ul>
 * @method string getVDBConfigId() 获取<p>VDB 引用ID</p>
 * @method void setVDBConfigId(string $VDBConfigId) 设置<p>VDB 引用ID</p>
 * @method string getVDBConfigName() 获取<p>VDB 引用配置名称</p>
 * @method void setVDBConfigName(string $VDBConfigName) 设置<p>VDB 引用配置名称</p>
 */
class AIGWVDBConfig extends AbstractModel
{
    /**
     * @var string <p>请求地址</p>
     */
    public $Host;

    /**
     * @var string <p>API key</p>
     */
    public $ApiKey;

    /**
     * @var string <p>vdb 数据库</p>
     */
    public $Database;

    /**
     * @var string <p>vdb 账号</p>
     */
    public $Account;

    /**
     * @var string <p>向量数据库类型</p><p>枚举值：</p><ul><li>ExternalVDB： 固定为外部VDB集群</li></ul>
     */
    public $Type;

    /**
     * @var string <p>VDB 引用ID</p>
     */
    public $VDBConfigId;

    /**
     * @var string <p>VDB 引用配置名称</p>
     */
    public $VDBConfigName;

    /**
     * @param string $Host <p>请求地址</p>
     * @param string $ApiKey <p>API key</p>
     * @param string $Database <p>vdb 数据库</p>
     * @param string $Account <p>vdb 账号</p>
     * @param string $Type <p>向量数据库类型</p><p>枚举值：</p><ul><li>ExternalVDB： 固定为外部VDB集群</li></ul>
     * @param string $VDBConfigId <p>VDB 引用ID</p>
     * @param string $VDBConfigName <p>VDB 引用配置名称</p>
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
        if (array_key_exists("Host",$param) and $param["Host"] !== null) {
            $this->Host = $param["Host"];
        }

        if (array_key_exists("ApiKey",$param) and $param["ApiKey"] !== null) {
            $this->ApiKey = $param["ApiKey"];
        }

        if (array_key_exists("Database",$param) and $param["Database"] !== null) {
            $this->Database = $param["Database"];
        }

        if (array_key_exists("Account",$param) and $param["Account"] !== null) {
            $this->Account = $param["Account"];
        }

        if (array_key_exists("Type",$param) and $param["Type"] !== null) {
            $this->Type = $param["Type"];
        }

        if (array_key_exists("VDBConfigId",$param) and $param["VDBConfigId"] !== null) {
            $this->VDBConfigId = $param["VDBConfigId"];
        }

        if (array_key_exists("VDBConfigName",$param) and $param["VDBConfigName"] !== null) {
            $this->VDBConfigName = $param["VDBConfigName"];
        }
    }
}
