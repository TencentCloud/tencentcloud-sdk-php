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
 * 简要指标
 *
 * @method string getId() 获取指标ID
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setId(string $Id) 设置指标ID
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getName() 获取指标英文名
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setName(string $Name) 设置指标英文名
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getLabel() 获取指标标签
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setLabel(string $Label) 设置指标标签
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getDescription() 获取指标业务口径
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setDescription(string $Description) 设置指标业务口径
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getCalculateDescription() 获取指标技术口径
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setCalculateDescription(string $CalculateDescription) 设置指标技术口径
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getNote() 获取指标备注
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setNote(string $Note) 设置指标备注
注意：此字段可能返回 null，表示取不到有效值。
 * @method integer getMetricLevel() 获取指标等级: 0-未定义 1-T1 2-T2 3-T3
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setMetricLevel(integer $MetricLevel) 设置指标等级: 0-未定义 1-T1 2-T2 3-T3
注意：此字段可能返回 null，表示取不到有效值。
 * @method integer getType() 获取指标类型: 0-简单指标 1-派生指标 2-转化指标 3-比例指标 4-累积指标等
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setType(integer $Type) 设置指标类型: 0-简单指标 1-派生指标 2-转化指标 3-比例指标 4-累积指标等
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getDevelopOwnerId() 获取技术负责人ID
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setDevelopOwnerId(string $DevelopOwnerId) 设置技术负责人ID
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getDevelopOwnerName() 获取技术负责人名称
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setDevelopOwnerName(string $DevelopOwnerName) 设置技术负责人名称
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getBusinessOwnerId() 获取业务负责人ID
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setBusinessOwnerId(string $BusinessOwnerId) 设置业务负责人ID
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getBusinessOwnerName() 获取业务负责人名称
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setBusinessOwnerName(string $BusinessOwnerName) 设置业务负责人名称
注意：此字段可能返回 null，表示取不到有效值。
 * @method integer getMetadataStatus() 获取元数据状态: 3-草稿 1-已发布 2-已下线
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setMetadataStatus(integer $MetadataStatus) 设置元数据状态: 3-草稿 1-已发布 2-已下线
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getIndex() 获取指标首字母索引
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setIndex(string $Index) 设置指标首字母索引
注意：此字段可能返回 null，表示取不到有效值。
 * @method OffsetWindowVO getOffsetWindow() 获取偏移窗口
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setOffsetWindow(OffsetWindowVO $OffsetWindow) 设置偏移窗口
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getFilter() 获取指标过滤条件
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setFilter(string $Filter) 设置指标过滤条件
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getSourceId() 获取来源ID
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setSourceId(string $SourceId) 设置来源ID
注意：此字段可能返回 null，表示取不到有效值。
 * @method array getRelatedSourceIdList() 获取依赖指标SourceId列表
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setRelatedSourceIdList(array $RelatedSourceIdList) 设置依赖指标SourceId列表
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getLogicalViewId() 获取<p>逻辑视图 ID（与 SourceId 二选一，SourceCategory=1 时有值）</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setLogicalViewId(string $LogicalViewId) 设置<p>逻辑视图 ID（与 SourceId 二选一，SourceCategory=1 时有值）</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method integer getSourceCategory() 获取<p>来源类型：0-数据源表 1-逻辑视图</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setSourceCategory(integer $SourceCategory) 设置<p>来源类型：0-数据源表 1-逻辑视图</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method array getRelatedLogicalViewIdList() 获取<p>依赖的简单指标的 LogicalViewId 列表（仅衍生指标有值，与 RelatedSourceIdList 互补：衍生指标可同时依赖数据表指标和逻辑视图指标，前端需两个列表都读取才能拿到完整的依赖来源集合）</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setRelatedLogicalViewIdList(array $RelatedLogicalViewIdList) 设置<p>依赖的简单指标的 LogicalViewId 列表（仅衍生指标有值，与 RelatedSourceIdList 互补：衍生指标可同时依赖数据表指标和逻辑视图指标，前端需两个列表都读取才能拿到完整的依赖来源集合）</p>
注意：此字段可能返回 null，表示取不到有效值。
 */
class SimpleMetricVO extends AbstractModel
{
    /**
     * @var string 指标ID
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Id;

    /**
     * @var string 指标英文名
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Name;

    /**
     * @var string 指标标签
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Label;

    /**
     * @var string 指标业务口径
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Description;

    /**
     * @var string 指标技术口径
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $CalculateDescription;

    /**
     * @var string 指标备注
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Note;

    /**
     * @var integer 指标等级: 0-未定义 1-T1 2-T2 3-T3
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $MetricLevel;

    /**
     * @var integer 指标类型: 0-简单指标 1-派生指标 2-转化指标 3-比例指标 4-累积指标等
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Type;

    /**
     * @var string 技术负责人ID
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $DevelopOwnerId;

    /**
     * @var string 技术负责人名称
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $DevelopOwnerName;

    /**
     * @var string 业务负责人ID
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $BusinessOwnerId;

    /**
     * @var string 业务负责人名称
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $BusinessOwnerName;

    /**
     * @var integer 元数据状态: 3-草稿 1-已发布 2-已下线
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $MetadataStatus;

    /**
     * @var string 指标首字母索引
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Index;

    /**
     * @var OffsetWindowVO 偏移窗口
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $OffsetWindow;

    /**
     * @var string 指标过滤条件
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Filter;

    /**
     * @var string 来源ID
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $SourceId;

    /**
     * @var array 依赖指标SourceId列表
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $RelatedSourceIdList;

    /**
     * @var string <p>逻辑视图 ID（与 SourceId 二选一，SourceCategory=1 时有值）</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $LogicalViewId;

    /**
     * @var integer <p>来源类型：0-数据源表 1-逻辑视图</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $SourceCategory;

    /**
     * @var array <p>依赖的简单指标的 LogicalViewId 列表（仅衍生指标有值，与 RelatedSourceIdList 互补：衍生指标可同时依赖数据表指标和逻辑视图指标，前端需两个列表都读取才能拿到完整的依赖来源集合）</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $RelatedLogicalViewIdList;

    /**
     * @param string $Id 指标ID
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $Name 指标英文名
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $Label 指标标签
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $Description 指标业务口径
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $CalculateDescription 指标技术口径
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $Note 指标备注
注意：此字段可能返回 null，表示取不到有效值。
     * @param integer $MetricLevel 指标等级: 0-未定义 1-T1 2-T2 3-T3
注意：此字段可能返回 null，表示取不到有效值。
     * @param integer $Type 指标类型: 0-简单指标 1-派生指标 2-转化指标 3-比例指标 4-累积指标等
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $DevelopOwnerId 技术负责人ID
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $DevelopOwnerName 技术负责人名称
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $BusinessOwnerId 业务负责人ID
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $BusinessOwnerName 业务负责人名称
注意：此字段可能返回 null，表示取不到有效值。
     * @param integer $MetadataStatus 元数据状态: 3-草稿 1-已发布 2-已下线
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $Index 指标首字母索引
注意：此字段可能返回 null，表示取不到有效值。
     * @param OffsetWindowVO $OffsetWindow 偏移窗口
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $Filter 指标过滤条件
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $SourceId 来源ID
注意：此字段可能返回 null，表示取不到有效值。
     * @param array $RelatedSourceIdList 依赖指标SourceId列表
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $LogicalViewId <p>逻辑视图 ID（与 SourceId 二选一，SourceCategory=1 时有值）</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param integer $SourceCategory <p>来源类型：0-数据源表 1-逻辑视图</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param array $RelatedLogicalViewIdList <p>依赖的简单指标的 LogicalViewId 列表（仅衍生指标有值，与 RelatedSourceIdList 互补：衍生指标可同时依赖数据表指标和逻辑视图指标，前端需两个列表都读取才能拿到完整的依赖来源集合）</p>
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

        if (array_key_exists("Description",$param) and $param["Description"] !== null) {
            $this->Description = $param["Description"];
        }

        if (array_key_exists("CalculateDescription",$param) and $param["CalculateDescription"] !== null) {
            $this->CalculateDescription = $param["CalculateDescription"];
        }

        if (array_key_exists("Note",$param) and $param["Note"] !== null) {
            $this->Note = $param["Note"];
        }

        if (array_key_exists("MetricLevel",$param) and $param["MetricLevel"] !== null) {
            $this->MetricLevel = $param["MetricLevel"];
        }

        if (array_key_exists("Type",$param) and $param["Type"] !== null) {
            $this->Type = $param["Type"];
        }

        if (array_key_exists("DevelopOwnerId",$param) and $param["DevelopOwnerId"] !== null) {
            $this->DevelopOwnerId = $param["DevelopOwnerId"];
        }

        if (array_key_exists("DevelopOwnerName",$param) and $param["DevelopOwnerName"] !== null) {
            $this->DevelopOwnerName = $param["DevelopOwnerName"];
        }

        if (array_key_exists("BusinessOwnerId",$param) and $param["BusinessOwnerId"] !== null) {
            $this->BusinessOwnerId = $param["BusinessOwnerId"];
        }

        if (array_key_exists("BusinessOwnerName",$param) and $param["BusinessOwnerName"] !== null) {
            $this->BusinessOwnerName = $param["BusinessOwnerName"];
        }

        if (array_key_exists("MetadataStatus",$param) and $param["MetadataStatus"] !== null) {
            $this->MetadataStatus = $param["MetadataStatus"];
        }

        if (array_key_exists("Index",$param) and $param["Index"] !== null) {
            $this->Index = $param["Index"];
        }

        if (array_key_exists("OffsetWindow",$param) and $param["OffsetWindow"] !== null) {
            $this->OffsetWindow = new OffsetWindowVO();
            $this->OffsetWindow->deserialize($param["OffsetWindow"]);
        }

        if (array_key_exists("Filter",$param) and $param["Filter"] !== null) {
            $this->Filter = $param["Filter"];
        }

        if (array_key_exists("SourceId",$param) and $param["SourceId"] !== null) {
            $this->SourceId = $param["SourceId"];
        }

        if (array_key_exists("RelatedSourceIdList",$param) and $param["RelatedSourceIdList"] !== null) {
            $this->RelatedSourceIdList = $param["RelatedSourceIdList"];
        }

        if (array_key_exists("LogicalViewId",$param) and $param["LogicalViewId"] !== null) {
            $this->LogicalViewId = $param["LogicalViewId"];
        }

        if (array_key_exists("SourceCategory",$param) and $param["SourceCategory"] !== null) {
            $this->SourceCategory = $param["SourceCategory"];
        }

        if (array_key_exists("RelatedLogicalViewIdList",$param) and $param["RelatedLogicalViewIdList"] !== null) {
            $this->RelatedLogicalViewIdList = $param["RelatedLogicalViewIdList"];
        }
    }
}
