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
 * 维度简要信息
 *
 * @method string getId() 获取<p>维度ID</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setId(string $Id) 设置<p>维度ID</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getName() 获取<p>维度标识</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setName(string $Name) 设置<p>维度标识</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getLabel() 获取<p>维度标签</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setLabel(string $Label) 设置<p>维度标签</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method integer getType() 获取<p>维度类型: 0-普通维度 1-时间维度 2-字典维度</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setType(integer $Type) 设置<p>维度类型: 0-普通维度 1-时间维度 2-字典维度</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getDescription() 获取<p>维度描述</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setDescription(string $Description) 设置<p>维度描述</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getColName() 获取<p>维度字段名</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setColName(string $ColName) 设置<p>维度字段名</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method DimensionTypeParamVO getTypeParam() 获取<p>维度参数JSON</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setTypeParam(DimensionTypeParamVO $TypeParam) 设置<p>维度参数JSON</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getDictCodeId() 获取<p>字典编码ID</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setDictCodeId(string $DictCodeId) 设置<p>字典编码ID</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getSourceId() 获取<p>来源ID</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setSourceId(string $SourceId) 设置<p>来源ID</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method SourceVO getSource() 获取<p>来源表信息</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setSource(SourceVO $Source) 设置<p>来源表信息</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getOwnerId() 获取<p>负责人ID</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setOwnerId(string $OwnerId) 设置<p>负责人ID</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getOwner() 获取<p>负责人名称</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setOwner(string $Owner) 设置<p>负责人名称</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getUpdateTime() 获取<p>更新时间（毫秒时间戳）</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setUpdateTime(string $UpdateTime) 设置<p>更新时间（毫秒时间戳）</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getLogicalViewId() 获取<p>逻辑视图ID</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setLogicalViewId(string $LogicalViewId) 设置<p>逻辑视图ID</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getLogicalViewName() 获取<p>逻辑视图名</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setLogicalViewName(string $LogicalViewName) 设置<p>逻辑视图名</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method integer getSourceCategory() 获取<p>来源类型: 0-数据表 1-逻辑视图</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setSourceCategory(integer $SourceCategory) 设置<p>来源类型: 0-数据表 1-逻辑视图</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method boolean getHasColumnPermission() 获取<p>是否有该维度的查询权限</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setHasColumnPermission(boolean $HasColumnPermission) 设置<p>是否有该维度的查询权限</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method array getSourceList() 获取维度关联的全部来源字段（指标详情/模型详情的维度展示用），物理表和逻辑视图均支持多个、可混合
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setSourceList(array $SourceList) 设置维度关联的全部来源字段（指标详情/模型详情的维度展示用），物理表和逻辑视图均支持多个、可混合
注意：此字段可能返回 null，表示取不到有效值。
 * @method integer getSourceCount() 获取关联来源数量（= SourceList 长度，单来源维度为 1）
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setSourceCount(integer $SourceCount) 设置关联来源数量（= SourceList 长度，单来源维度为 1）
注意：此字段可能返回 null，表示取不到有效值。
 */
class SimpleDimensionVO extends AbstractModel
{
    /**
     * @var string <p>维度ID</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Id;

    /**
     * @var string <p>维度标识</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Name;

    /**
     * @var string <p>维度标签</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Label;

    /**
     * @var integer <p>维度类型: 0-普通维度 1-时间维度 2-字典维度</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Type;

    /**
     * @var string <p>维度描述</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Description;

    /**
     * @var string <p>维度字段名</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $ColName;

    /**
     * @var DimensionTypeParamVO <p>维度参数JSON</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $TypeParam;

    /**
     * @var string <p>字典编码ID</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $DictCodeId;

    /**
     * @var string <p>来源ID</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $SourceId;

    /**
     * @var SourceVO <p>来源表信息</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Source;

    /**
     * @var string <p>负责人ID</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $OwnerId;

    /**
     * @var string <p>负责人名称</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Owner;

    /**
     * @var string <p>更新时间（毫秒时间戳）</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $UpdateTime;

    /**
     * @var string <p>逻辑视图ID</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $LogicalViewId;

    /**
     * @var string <p>逻辑视图名</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $LogicalViewName;

    /**
     * @var integer <p>来源类型: 0-数据表 1-逻辑视图</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $SourceCategory;

    /**
     * @var boolean <p>是否有该维度的查询权限</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $HasColumnPermission;

    /**
     * @var array 维度关联的全部来源字段（指标详情/模型详情的维度展示用），物理表和逻辑视图均支持多个、可混合
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $SourceList;

    /**
     * @var integer 关联来源数量（= SourceList 长度，单来源维度为 1）
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $SourceCount;

    /**
     * @param string $Id <p>维度ID</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $Name <p>维度标识</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $Label <p>维度标签</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param integer $Type <p>维度类型: 0-普通维度 1-时间维度 2-字典维度</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $Description <p>维度描述</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $ColName <p>维度字段名</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param DimensionTypeParamVO $TypeParam <p>维度参数JSON</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $DictCodeId <p>字典编码ID</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $SourceId <p>来源ID</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param SourceVO $Source <p>来源表信息</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $OwnerId <p>负责人ID</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $Owner <p>负责人名称</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $UpdateTime <p>更新时间（毫秒时间戳）</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $LogicalViewId <p>逻辑视图ID</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $LogicalViewName <p>逻辑视图名</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param integer $SourceCategory <p>来源类型: 0-数据表 1-逻辑视图</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param boolean $HasColumnPermission <p>是否有该维度的查询权限</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param array $SourceList 维度关联的全部来源字段（指标详情/模型详情的维度展示用），物理表和逻辑视图均支持多个、可混合
注意：此字段可能返回 null，表示取不到有效值。
     * @param integer $SourceCount 关联来源数量（= SourceList 长度，单来源维度为 1）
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

        if (array_key_exists("Name",$param) and $param["Name"] !== null) {
            $this->Name = $param["Name"];
        }

        if (array_key_exists("Label",$param) and $param["Label"] !== null) {
            $this->Label = $param["Label"];
        }

        if (array_key_exists("Type",$param) and $param["Type"] !== null) {
            $this->Type = $param["Type"];
        }

        if (array_key_exists("Description",$param) and $param["Description"] !== null) {
            $this->Description = $param["Description"];
        }

        if (array_key_exists("ColName",$param) and $param["ColName"] !== null) {
            $this->ColName = $param["ColName"];
        }

        if (array_key_exists("TypeParam",$param) and $param["TypeParam"] !== null) {
            $this->TypeParam = new DimensionTypeParamVO();
            $this->TypeParam->deserialize($param["TypeParam"]);
        }

        if (array_key_exists("DictCodeId",$param) and $param["DictCodeId"] !== null) {
            $this->DictCodeId = $param["DictCodeId"];
        }

        if (array_key_exists("SourceId",$param) and $param["SourceId"] !== null) {
            $this->SourceId = $param["SourceId"];
        }

        if (array_key_exists("Source",$param) and $param["Source"] !== null) {
            $this->Source = new SourceVO();
            $this->Source->deserialize($param["Source"]);
        }

        if (array_key_exists("OwnerId",$param) and $param["OwnerId"] !== null) {
            $this->OwnerId = $param["OwnerId"];
        }

        if (array_key_exists("Owner",$param) and $param["Owner"] !== null) {
            $this->Owner = $param["Owner"];
        }

        if (array_key_exists("UpdateTime",$param) and $param["UpdateTime"] !== null) {
            $this->UpdateTime = $param["UpdateTime"];
        }

        if (array_key_exists("LogicalViewId",$param) and $param["LogicalViewId"] !== null) {
            $this->LogicalViewId = $param["LogicalViewId"];
        }

        if (array_key_exists("LogicalViewName",$param) and $param["LogicalViewName"] !== null) {
            $this->LogicalViewName = $param["LogicalViewName"];
        }

        if (array_key_exists("SourceCategory",$param) and $param["SourceCategory"] !== null) {
            $this->SourceCategory = $param["SourceCategory"];
        }

        if (array_key_exists("HasColumnPermission",$param) and $param["HasColumnPermission"] !== null) {
            $this->HasColumnPermission = $param["HasColumnPermission"];
        }

        if (array_key_exists("SourceList",$param) and $param["SourceList"] !== null) {
            $this->SourceList = [];
            foreach ($param["SourceList"] as $key => $value){
                $obj = new DimensionSourceVO();
                $obj->deserialize($value);
                array_push($this->SourceList, $obj);
            }
        }

        if (array_key_exists("SourceCount",$param) and $param["SourceCount"] !== null) {
            $this->SourceCount = $param["SourceCount"];
        }
    }
}
