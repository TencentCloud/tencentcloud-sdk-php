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
namespace TencentCloud\Dbbrain\V20210527\Models;
use TencentCloud\Common\AbstractModel;

/**
 * CreateTableSpaceDataRefreshTaskV2请求参数结构体
 *
 * @method string getProduct() 获取<p>服务产品类型，mysql, cynosdb, dcdb, mariadb, postgres, mongodb, tdstore, sqlserver</p>
 * @method void setProduct(string $Product) 设置<p>服务产品类型，mysql, cynosdb, dcdb, mariadb, postgres, mongodb, tdstore, sqlserver</p>
 * @method string getTableSchema() 获取<p>数据库名（SchemaName）。与 TableName 同时传入时执行单库刷新（仅刷新指定表）。</p>
 * @method void setTableSchema(string $TableSchema) 设置<p>数据库名（SchemaName）。与 TableName 同时传入时执行单库刷新（仅刷新指定表）。</p>
 * @method string getTableName() 获取<p>表名（TableName）。与 TableSchema 同时传入时执行单库刷新；支持逗号分隔多个表名，</p>
 * @method void setTableName(string $TableName) 设置<p>表名（TableName）。与 TableSchema 同时传入时执行单库刷新；支持逗号分隔多个表名，</p>
 * @method string getClusterId() 获取<p>集群 ID（dcdb 产品场景使用，与 InstanceId 二选一）。</p>
 * @method void setClusterId(string $ClusterId) 设置<p>集群 ID（dcdb 产品场景使用，与 InstanceId 二选一）。</p>
 * @method string getInstanceId() 获取<p>InstanceId（字段详细说明待补充）</p>
 * @method void setInstanceId(string $InstanceId) 设置<p>InstanceId（字段详细说明待补充）</p>
 */
class CreateTableSpaceDataRefreshTaskV2Request extends AbstractModel
{
    /**
     * @var string <p>服务产品类型，mysql, cynosdb, dcdb, mariadb, postgres, mongodb, tdstore, sqlserver</p>
     */
    public $Product;

    /**
     * @var string <p>数据库名（SchemaName）。与 TableName 同时传入时执行单库刷新（仅刷新指定表）。</p>
     */
    public $TableSchema;

    /**
     * @var string <p>表名（TableName）。与 TableSchema 同时传入时执行单库刷新；支持逗号分隔多个表名，</p>
     */
    public $TableName;

    /**
     * @var string <p>集群 ID（dcdb 产品场景使用，与 InstanceId 二选一）。</p>
     */
    public $ClusterId;

    /**
     * @var string <p>InstanceId（字段详细说明待补充）</p>
     */
    public $InstanceId;

    /**
     * @param string $Product <p>服务产品类型，mysql, cynosdb, dcdb, mariadb, postgres, mongodb, tdstore, sqlserver</p>
     * @param string $TableSchema <p>数据库名（SchemaName）。与 TableName 同时传入时执行单库刷新（仅刷新指定表）。</p>
     * @param string $TableName <p>表名（TableName）。与 TableSchema 同时传入时执行单库刷新；支持逗号分隔多个表名，</p>
     * @param string $ClusterId <p>集群 ID（dcdb 产品场景使用，与 InstanceId 二选一）。</p>
     * @param string $InstanceId <p>InstanceId（字段详细说明待补充）</p>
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
        if (array_key_exists("Product",$param) and $param["Product"] !== null) {
            $this->Product = $param["Product"];
        }

        if (array_key_exists("TableSchema",$param) and $param["TableSchema"] !== null) {
            $this->TableSchema = $param["TableSchema"];
        }

        if (array_key_exists("TableName",$param) and $param["TableName"] !== null) {
            $this->TableName = $param["TableName"];
        }

        if (array_key_exists("ClusterId",$param) and $param["ClusterId"] !== null) {
            $this->ClusterId = $param["ClusterId"];
        }

        if (array_key_exists("InstanceId",$param) and $param["InstanceId"] !== null) {
            $this->InstanceId = $param["InstanceId"];
        }
    }
}
