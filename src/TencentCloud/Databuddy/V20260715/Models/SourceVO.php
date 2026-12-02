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
 * 数据源
 *
 * @method string getId() 获取<p>ID</p>
 * @method void setId(string $Id) 设置<p>ID</p>
 * @method string getCatalogName() 获取<p>目录名</p>
 * @method void setCatalogName(string $CatalogName) 设置<p>目录名</p>
 * @method string getDatabaseName() 获取<p>库名</p>
 * @method void setDatabaseName(string $DatabaseName) 设置<p>库名</p>
 * @method string getTableName() 获取<p>表名</p>
 * @method void setTableName(string $TableName) 设置<p>表名</p>
 * @method string getDatasourceId() 获取<p>数据源 ID</p>
 * @method void setDatasourceId(string $DatasourceId) 设置<p>数据源 ID</p>
 * @method string getTableType() 获取<p>表类型。直连（AccessType=1）：数据源 ConnectionType（MYSQL / DORIS / ...）；非直连（AccessType=2）：TCC / SETATS</p>
 * @method void setTableType(string $TableType) 设置<p>表类型。直连（AccessType=1）：数据源 ConnectionType（MYSQL / DORIS / ...）；非直连（AccessType=2）：TCC / SETATS</p>
 * @method integer getAccessType() 获取<p>接入类型：1=DIRECT（直连数据源）2=PLATFORM（非直连 / 平台接入）</p>
 * @method void setAccessType(integer $AccessType) 设置<p>接入类型：1=DIRECT（直连数据源）2=PLATFORM（非直连 / 平台接入）</p>
 * @method string getDatasourceName() 获取<p>数据源名称</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setDatasourceName(string $DatasourceName) 设置<p>数据源名称</p>
注意：此字段可能返回 null，表示取不到有效值。
 */
class SourceVO extends AbstractModel
{
    /**
     * @var string <p>ID</p>
     */
    public $Id;

    /**
     * @var string <p>目录名</p>
     */
    public $CatalogName;

    /**
     * @var string <p>库名</p>
     */
    public $DatabaseName;

    /**
     * @var string <p>表名</p>
     */
    public $TableName;

    /**
     * @var string <p>数据源 ID</p>
     */
    public $DatasourceId;

    /**
     * @var string <p>表类型。直连（AccessType=1）：数据源 ConnectionType（MYSQL / DORIS / ...）；非直连（AccessType=2）：TCC / SETATS</p>
     */
    public $TableType;

    /**
     * @var integer <p>接入类型：1=DIRECT（直连数据源）2=PLATFORM（非直连 / 平台接入）</p>
     */
    public $AccessType;

    /**
     * @var string <p>数据源名称</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $DatasourceName;

    /**
     * @param string $Id <p>ID</p>
     * @param string $CatalogName <p>目录名</p>
     * @param string $DatabaseName <p>库名</p>
     * @param string $TableName <p>表名</p>
     * @param string $DatasourceId <p>数据源 ID</p>
     * @param string $TableType <p>表类型。直连（AccessType=1）：数据源 ConnectionType（MYSQL / DORIS / ...）；非直连（AccessType=2）：TCC / SETATS</p>
     * @param integer $AccessType <p>接入类型：1=DIRECT（直连数据源）2=PLATFORM（非直连 / 平台接入）</p>
     * @param string $DatasourceName <p>数据源名称</p>
注意：此字段可能返回 null，表示取不到有效值。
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
        if (array_key_exists("Id",$param) and $param["Id"] !== null) {
            $this->Id = $param["Id"];
        }

        if (array_key_exists("CatalogName",$param) and $param["CatalogName"] !== null) {
            $this->CatalogName = $param["CatalogName"];
        }

        if (array_key_exists("DatabaseName",$param) and $param["DatabaseName"] !== null) {
            $this->DatabaseName = $param["DatabaseName"];
        }

        if (array_key_exists("TableName",$param) and $param["TableName"] !== null) {
            $this->TableName = $param["TableName"];
        }

        if (array_key_exists("DatasourceId",$param) and $param["DatasourceId"] !== null) {
            $this->DatasourceId = $param["DatasourceId"];
        }

        if (array_key_exists("TableType",$param) and $param["TableType"] !== null) {
            $this->TableType = $param["TableType"];
        }

        if (array_key_exists("AccessType",$param) and $param["AccessType"] !== null) {
            $this->AccessType = $param["AccessType"];
        }

        if (array_key_exists("DatasourceName",$param) and $param["DatasourceName"] !== null) {
            $this->DatasourceName = $param["DatasourceName"];
        }
    }
}
