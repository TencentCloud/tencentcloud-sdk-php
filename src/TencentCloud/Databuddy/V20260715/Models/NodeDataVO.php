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
 * 节点数据
 *
 * @method string getDatasourceId() 获取数据源ID
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setDatasourceId(string $DatasourceId) 设置数据源ID
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getDatasourceName() 获取数据源名称
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setDatasourceName(string $DatasourceName) 设置数据源名称
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getCatalogName() 获取数据目录名称
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setCatalogName(string $CatalogName) 设置数据目录名称
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getDatabaseId() 获取库ID
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setDatabaseId(string $DatabaseId) 设置库ID
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getDatabaseName() 获取库名称
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setDatabaseName(string $DatabaseName) 设置库名称
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getTableId() 获取表ID
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setTableId(string $TableId) 设置表ID
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getTableName() 获取表名
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setTableName(string $TableName) 设置表名
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getTableNameCn() 获取表中文名
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setTableNameCn(string $TableNameCn) 设置表中文名
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getTableDesc() 获取表描述
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setTableDesc(string $TableDesc) 设置表描述
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getTableType() 获取表类型
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setTableType(string $TableType) 设置表类型
注意：此字段可能返回 null，表示取不到有效值。
 * @method boolean getMainNode() 获取是否主表
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setMainNode(boolean $MainNode) 设置是否主表
注意：此字段可能返回 null，表示取不到有效值。
 * @method array getColList() 获取字段列表
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setColList(array $ColList) 设置字段列表
注意：此字段可能返回 null，表示取不到有效值。
 * @method array getExpressionList() 获取表达式列表
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setExpressionList(array $ExpressionList) 设置表达式列表
注意：此字段可能返回 null，表示取不到有效值。
 * @method integer getAccessType() 获取接入类型: 0-PLATFORM
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setAccessType(integer $AccessType) 设置接入类型: 0-PLATFORM
注意：此字段可能返回 null，表示取不到有效值。
 * @method integer getSourceCategory() 获取来源类型: 0-数据表 1-逻辑视图
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setSourceCategory(integer $SourceCategory) 设置来源类型: 0-数据表 1-逻辑视图
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getLogicalViewId() 获取逻辑视图ID
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setLogicalViewId(string $LogicalViewId) 设置逻辑视图ID
注意：此字段可能返回 null，表示取不到有效值。
 */
class NodeDataVO extends AbstractModel
{
    /**
     * @var string 数据源ID
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $DatasourceId;

    /**
     * @var string 数据源名称
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $DatasourceName;

    /**
     * @var string 数据目录名称
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $CatalogName;

    /**
     * @var string 库ID
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $DatabaseId;

    /**
     * @var string 库名称
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $DatabaseName;

    /**
     * @var string 表ID
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $TableId;

    /**
     * @var string 表名
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $TableName;

    /**
     * @var string 表中文名
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $TableNameCn;

    /**
     * @var string 表描述
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $TableDesc;

    /**
     * @var string 表类型
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $TableType;

    /**
     * @var boolean 是否主表
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $MainNode;

    /**
     * @var array 字段列表
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $ColList;

    /**
     * @var array 表达式列表
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $ExpressionList;

    /**
     * @var integer 接入类型: 0-PLATFORM
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $AccessType;

    /**
     * @var integer 来源类型: 0-数据表 1-逻辑视图
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $SourceCategory;

    /**
     * @var string 逻辑视图ID
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $LogicalViewId;

    /**
     * @param string $DatasourceId 数据源ID
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $DatasourceName 数据源名称
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $CatalogName 数据目录名称
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $DatabaseId 库ID
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $DatabaseName 库名称
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $TableId 表ID
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $TableName 表名
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $TableNameCn 表中文名
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $TableDesc 表描述
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $TableType 表类型
注意：此字段可能返回 null，表示取不到有效值。
     * @param boolean $MainNode 是否主表
注意：此字段可能返回 null，表示取不到有效值。
     * @param array $ColList 字段列表
注意：此字段可能返回 null，表示取不到有效值。
     * @param array $ExpressionList 表达式列表
注意：此字段可能返回 null，表示取不到有效值。
     * @param integer $AccessType 接入类型: 0-PLATFORM
注意：此字段可能返回 null，表示取不到有效值。
     * @param integer $SourceCategory 来源类型: 0-数据表 1-逻辑视图
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $LogicalViewId 逻辑视图ID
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
        if (array_key_exists("DatasourceId",$param) and $param["DatasourceId"] !== null) {
            $this->DatasourceId = $param["DatasourceId"];
        }

        if (array_key_exists("DatasourceName",$param) and $param["DatasourceName"] !== null) {
            $this->DatasourceName = $param["DatasourceName"];
        }

        if (array_key_exists("CatalogName",$param) and $param["CatalogName"] !== null) {
            $this->CatalogName = $param["CatalogName"];
        }

        if (array_key_exists("DatabaseId",$param) and $param["DatabaseId"] !== null) {
            $this->DatabaseId = $param["DatabaseId"];
        }

        if (array_key_exists("DatabaseName",$param) and $param["DatabaseName"] !== null) {
            $this->DatabaseName = $param["DatabaseName"];
        }

        if (array_key_exists("TableId",$param) and $param["TableId"] !== null) {
            $this->TableId = $param["TableId"];
        }

        if (array_key_exists("TableName",$param) and $param["TableName"] !== null) {
            $this->TableName = $param["TableName"];
        }

        if (array_key_exists("TableNameCn",$param) and $param["TableNameCn"] !== null) {
            $this->TableNameCn = $param["TableNameCn"];
        }

        if (array_key_exists("TableDesc",$param) and $param["TableDesc"] !== null) {
            $this->TableDesc = $param["TableDesc"];
        }

        if (array_key_exists("TableType",$param) and $param["TableType"] !== null) {
            $this->TableType = $param["TableType"];
        }

        if (array_key_exists("MainNode",$param) and $param["MainNode"] !== null) {
            $this->MainNode = $param["MainNode"];
        }

        if (array_key_exists("ColList",$param) and $param["ColList"] !== null) {
            $this->ColList = [];
            foreach ($param["ColList"] as $key => $value){
                $obj = new ColVO();
                $obj->deserialize($value);
                array_push($this->ColList, $obj);
            }
        }

        if (array_key_exists("ExpressionList",$param) and $param["ExpressionList"] !== null) {
            $this->ExpressionList = [];
            foreach ($param["ExpressionList"] as $key => $value){
                $obj = new ExpressionVO();
                $obj->deserialize($value);
                array_push($this->ExpressionList, $obj);
            }
        }

        if (array_key_exists("AccessType",$param) and $param["AccessType"] !== null) {
            $this->AccessType = $param["AccessType"];
        }

        if (array_key_exists("SourceCategory",$param) and $param["SourceCategory"] !== null) {
            $this->SourceCategory = $param["SourceCategory"];
        }

        if (array_key_exists("LogicalViewId",$param) and $param["LogicalViewId"] !== null) {
            $this->LogicalViewId = $param["LogicalViewId"];
        }
    }
}
