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
 * 维度来源绑定。一个维度可关联多个表/逻辑视图字段，每条绑定描述该来源下的字段信息；物理表和逻辑视图均支持多个、可混合。多来源必须在同一个目录（catalog）下，数据源与目录来源统一取顶层 DimensionVO 对应字段
 *
 * @method string getId() 获取绑定记录 ID
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setId(string $Id) 设置绑定记录 ID
注意：此字段可能返回 null，表示取不到有效值。
 * @method integer getSourceCategory() 获取来源类型：0-数据表 1-逻辑视图
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setSourceCategory(integer $SourceCategory) 设置来源类型：0-数据表 1-逻辑视图
注意：此字段可能返回 null，表示取不到有效值。
 * @method SourceVO getSource() 获取来源表信息（SourceCategory=0 时有值），含库名/表名/catalog
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setSource(SourceVO $Source) 设置来源表信息（SourceCategory=0 时有值），含库名/表名/catalog
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getLogicalViewId() 获取逻辑视图 ID（SourceCategory=1 时有值）
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setLogicalViewId(string $LogicalViewId) 设置逻辑视图 ID（SourceCategory=1 时有值）
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getLogicalViewName() 获取逻辑视图名称（SourceCategory=1 时有值）
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setLogicalViewName(string $LogicalViewName) 设置逻辑视图名称（SourceCategory=1 时有值）
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getColName() 获取该来源下的维度字段名（各来源的列名可以不同）
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setColName(string $ColName) 设置该来源下的维度字段名（各来源的列名可以不同）
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getColType() 获取该来源下的字段类型
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setColType(string $ColType) 设置该来源下的字段类型
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getColDesc() 获取该来源下的字段描述
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setColDesc(string $ColDesc) 设置该来源下的字段描述
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getExpression() 获取该来源下的虚拟字段表达式；非空即虚拟字段；多来源限定同一目录，数据源/目录来源见顶层 DimensionVO 对应字段
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setExpression(string $Expression) 设置该来源下的虚拟字段表达式；非空即虚拟字段；多来源限定同一目录，数据源/目录来源见顶层 DimensionVO 对应字段
注意：此字段可能返回 null，表示取不到有效值。
 * @method boolean getPartitionCol() 获取该来源下是否分区字段
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setPartitionCol(boolean $PartitionCol) 设置该来源下是否分区字段
注意：此字段可能返回 null，表示取不到有效值。
 * @method boolean getPrimaryBinding() 获取是否主绑定：字典取值来源、旧协议单值字段（ColName、Source）的取值来源；SourceList 中恰有一条为 true
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setPrimaryBinding(boolean $PrimaryBinding) 设置是否主绑定：字典取值来源、旧协议单值字段（ColName、Source）的取值来源；SourceList 中恰有一条为 true
注意：此字段可能返回 null，表示取不到有效值。
 */
class DimensionSourceVO extends AbstractModel
{
    /**
     * @var string 绑定记录 ID
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Id;

    /**
     * @var integer 来源类型：0-数据表 1-逻辑视图
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $SourceCategory;

    /**
     * @var SourceVO 来源表信息（SourceCategory=0 时有值），含库名/表名/catalog
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Source;

    /**
     * @var string 逻辑视图 ID（SourceCategory=1 时有值）
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $LogicalViewId;

    /**
     * @var string 逻辑视图名称（SourceCategory=1 时有值）
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $LogicalViewName;

    /**
     * @var string 该来源下的维度字段名（各来源的列名可以不同）
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $ColName;

    /**
     * @var string 该来源下的字段类型
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $ColType;

    /**
     * @var string 该来源下的字段描述
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $ColDesc;

    /**
     * @var string 该来源下的虚拟字段表达式；非空即虚拟字段；多来源限定同一目录，数据源/目录来源见顶层 DimensionVO 对应字段
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Expression;

    /**
     * @var boolean 该来源下是否分区字段
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $PartitionCol;

    /**
     * @var boolean 是否主绑定：字典取值来源、旧协议单值字段（ColName、Source）的取值来源；SourceList 中恰有一条为 true
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $PrimaryBinding;

    /**
     * @param string $Id 绑定记录 ID
注意：此字段可能返回 null，表示取不到有效值。
     * @param integer $SourceCategory 来源类型：0-数据表 1-逻辑视图
注意：此字段可能返回 null，表示取不到有效值。
     * @param SourceVO $Source 来源表信息（SourceCategory=0 时有值），含库名/表名/catalog
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $LogicalViewId 逻辑视图 ID（SourceCategory=1 时有值）
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $LogicalViewName 逻辑视图名称（SourceCategory=1 时有值）
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $ColName 该来源下的维度字段名（各来源的列名可以不同）
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $ColType 该来源下的字段类型
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $ColDesc 该来源下的字段描述
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $Expression 该来源下的虚拟字段表达式；非空即虚拟字段；多来源限定同一目录，数据源/目录来源见顶层 DimensionVO 对应字段
注意：此字段可能返回 null，表示取不到有效值。
     * @param boolean $PartitionCol 该来源下是否分区字段
注意：此字段可能返回 null，表示取不到有效值。
     * @param boolean $PrimaryBinding 是否主绑定：字典取值来源、旧协议单值字段（ColName、Source）的取值来源；SourceList 中恰有一条为 true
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

        if (array_key_exists("SourceCategory",$param) and $param["SourceCategory"] !== null) {
            $this->SourceCategory = $param["SourceCategory"];
        }

        if (array_key_exists("Source",$param) and $param["Source"] !== null) {
            $this->Source = new SourceVO();
            $this->Source->deserialize($param["Source"]);
        }

        if (array_key_exists("LogicalViewId",$param) and $param["LogicalViewId"] !== null) {
            $this->LogicalViewId = $param["LogicalViewId"];
        }

        if (array_key_exists("LogicalViewName",$param) and $param["LogicalViewName"] !== null) {
            $this->LogicalViewName = $param["LogicalViewName"];
        }

        if (array_key_exists("ColName",$param) and $param["ColName"] !== null) {
            $this->ColName = $param["ColName"];
        }

        if (array_key_exists("ColType",$param) and $param["ColType"] !== null) {
            $this->ColType = $param["ColType"];
        }

        if (array_key_exists("ColDesc",$param) and $param["ColDesc"] !== null) {
            $this->ColDesc = $param["ColDesc"];
        }

        if (array_key_exists("Expression",$param) and $param["Expression"] !== null) {
            $this->Expression = $param["Expression"];
        }

        if (array_key_exists("PartitionCol",$param) and $param["PartitionCol"] !== null) {
            $this->PartitionCol = $param["PartitionCol"];
        }

        if (array_key_exists("PrimaryBinding",$param) and $param["PrimaryBinding"] !== null) {
            $this->PrimaryBinding = $param["PrimaryBinding"];
        }
    }
}
