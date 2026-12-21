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
 * ListSemanticModels请求参数结构体
 *
 * @method string getWorkspaceId() 获取<p>工作空间ID</p>
 * @method void setWorkspaceId(string $WorkspaceId) 设置<p>工作空间ID</p>
 * @method array getIdList() 获取<p>模型ID列表，通过ListSemanticModels接口获取</p>
 * @method void setIdList(array $IdList) 设置<p>模型ID列表，通过ListSemanticModels接口获取</p>
 * @method string getKeyWord() 获取<p>【已废弃，请改用 Keyword】为兼容存量调用方保留，与 Keyword 同时传时以 Keyword 为准</p><p>关键词</p>
 * @method void setKeyWord(string $KeyWord) 设置<p>【已废弃，请改用 Keyword】为兼容存量调用方保留，与 Keyword 同时传时以 Keyword 为准</p><p>关键词</p>
 * @method string getKeyword() 获取<p>关键词</p><p>规范拼写，替代 KeyWord；与 KeyWord 同时传时以本字段为准</p>
 * @method void setKeyword(string $Keyword) 设置<p>关键词</p><p>规范拼写，替代 KeyWord；与 KeyWord 同时传时以本字段为准</p>
 * @method array getOwnerList() 获取<p>负责人列表</p>
 * @method void setOwnerList(array $OwnerList) 设置<p>负责人列表</p>
 * @method array getUpdateUserList() 获取<p>更新人列表</p>
 * @method void setUpdateUserList(array $UpdateUserList) 设置<p>更新人列表</p>
 * @method string getStartUpdateTime() 获取<p>开始更新时间</p>
 * @method void setStartUpdateTime(string $StartUpdateTime) 设置<p>开始更新时间</p>
 * @method string getEndUpdateTime() 获取<p>结束更新时间</p>
 * @method void setEndUpdateTime(string $EndUpdateTime) 设置<p>结束更新时间</p>
 * @method array getMetadataStatusList() 获取<p>元数据状态列表</p>
 * @method void setMetadataStatusList(array $MetadataStatusList) 设置<p>元数据状态列表</p>
 * @method string getOrderByUpdateTime() 获取<p>排序方式</p>
 * @method void setOrderByUpdateTime(string $OrderByUpdateTime) 设置<p>排序方式</p>
 * @method integer getPageNumber() 获取<p>页码</p><p>页码，从 1 开始</p>
 * @method void setPageNumber(integer $PageNumber) 设置<p>页码</p><p>页码，从 1 开始</p>
 * @method integer getPageSize() 获取<p>每页大小</p><p>每页返回条数，取值范围 [10, 200]，默认 10</p>
 * @method void setPageSize(integer $PageSize) 设置<p>每页大小</p><p>每页返回条数，取值范围 [10, 200]，默认 10</p>
 * @method string getDatasourceId() 获取<p>数据源 ID 筛选，关联 t_source.datasource_id（不传=不参与筛选），可通过ListConnections接口获取</p>
 * @method void setDatasourceId(string $DatasourceId) 设置<p>数据源 ID 筛选，关联 t_source.datasource_id（不传=不参与筛选），可通过ListConnections接口获取</p>
 * @method boolean getFilterNullDatasource() 获取<p>筛选未关联任何数据源的语义模型（DatasourceId 为空且 FilterNullDatasource=true 时生效）</p>
 * @method void setFilterNullDatasource(boolean $FilterNullDatasource) 设置<p>筛选未关联任何数据源的语义模型（DatasourceId 为空且 FilterNullDatasource=true 时生效）</p>
 * @method string getCatalogSource() 获取<p>目录来源筛选，可选，取值: METALAKE / SETATS（非法取值报 InvalidParameterValue）。按语义模型主表（main_source_id 对应 t_source 行）的 table_type 过滤，与 SemanticModelVO.CatalogSource 归一规则一致：SETATS 仅匹配主表非直连且 table_type = 'SETATS' 的模型；METALAKE 匹配主表非直连且 table_type 非 'SETATS'（含存量空/脏 table_type 兜底）的模型；直连主表 / 无主表（含主表为逻辑视图）的模型不匹配任何 CatalogSource 筛选值。不传或空串表示不参与筛选</p>
 * @method void setCatalogSource(string $CatalogSource) 设置<p>目录来源筛选，可选，取值: METALAKE / SETATS（非法取值报 InvalidParameterValue）。按语义模型主表（main_source_id 对应 t_source 行）的 table_type 过滤，与 SemanticModelVO.CatalogSource 归一规则一致：SETATS 仅匹配主表非直连且 table_type = 'SETATS' 的模型；METALAKE 匹配主表非直连且 table_type 非 'SETATS'（含存量空/脏 table_type 兜底）的模型；直连主表 / 无主表（含主表为逻辑视图）的模型不匹配任何 CatalogSource 筛选值。不传或空串表示不参与筛选</p>
 * @method boolean getOrphanOnly() 获取<p>仅筛选未关联任何业务域的语义模型，默认 false。模型标签未命中任何存活业务域标签。true 时忽略 DomainIdList（两者互斥）</p>
 * @method void setOrphanOnly(boolean $OrphanOnly) 设置<p>仅筛选未关联任何业务域的语义模型，默认 false。模型标签未命中任何存活业务域标签。true 时忽略 DomainIdList（两者互斥）</p>
 * @method array getDomainIdList() 获取<p>业务域 ID 列表，按业务域筛选。传入后通过业务域关联的标签反查命中的语义模型 ID 集合，与入参的 IdList 取并集进行查询。业务域 ID 可通过 wedata 云 API 的 ListOntologyDomains 接口获取</p>
 * @method void setDomainIdList(array $DomainIdList) 设置<p>业务域 ID 列表，按业务域筛选。传入后通过业务域关联的标签反查命中的语义模型 ID 集合，与入参的 IdList 取并集进行查询。业务域 ID 可通过 wedata 云 API 的 ListOntologyDomains 接口获取</p>
 * @method array getOrderBys() 获取<p>多字段排序参数列表，数组顺序即排序优先级，同一个 Name 不得重复。Name 当前仅支持 UpdateTime-按更新时间排序；Direction 取值：Asc-升序，Desc-降序。与 OrderByUpdateTime 同时传入时以 OrderBys 为准</p>
 * @method void setOrderBys(array $OrderBys) 设置<p>多字段排序参数列表，数组顺序即排序优先级，同一个 Name 不得重复。Name 当前仅支持 UpdateTime-按更新时间排序；Direction 取值：Asc-升序，Desc-降序。与 OrderByUpdateTime 同时传入时以 OrderBys 为准</p>
 */
class ListSemanticModelsRequest extends AbstractModel
{
    /**
     * @var string <p>工作空间ID</p>
     */
    public $WorkspaceId;

    /**
     * @var array <p>模型ID列表，通过ListSemanticModels接口获取</p>
     */
    public $IdList;

    /**
     * @var string <p>【已废弃，请改用 Keyword】为兼容存量调用方保留，与 Keyword 同时传时以 Keyword 为准</p><p>关键词</p>
     * @deprecated
     */
    public $KeyWord;

    /**
     * @var string <p>关键词</p><p>规范拼写，替代 KeyWord；与 KeyWord 同时传时以本字段为准</p>
     */
    public $Keyword;

    /**
     * @var array <p>负责人列表</p>
     */
    public $OwnerList;

    /**
     * @var array <p>更新人列表</p>
     */
    public $UpdateUserList;

    /**
     * @var string <p>开始更新时间</p>
     */
    public $StartUpdateTime;

    /**
     * @var string <p>结束更新时间</p>
     */
    public $EndUpdateTime;

    /**
     * @var array <p>元数据状态列表</p>
     */
    public $MetadataStatusList;

    /**
     * @var string <p>排序方式</p>
     */
    public $OrderByUpdateTime;

    /**
     * @var integer <p>页码</p><p>页码，从 1 开始</p>
     */
    public $PageNumber;

    /**
     * @var integer <p>每页大小</p><p>每页返回条数，取值范围 [10, 200]，默认 10</p>
     */
    public $PageSize;

    /**
     * @var string <p>数据源 ID 筛选，关联 t_source.datasource_id（不传=不参与筛选），可通过ListConnections接口获取</p>
     */
    public $DatasourceId;

    /**
     * @var boolean <p>筛选未关联任何数据源的语义模型（DatasourceId 为空且 FilterNullDatasource=true 时生效）</p>
     */
    public $FilterNullDatasource;

    /**
     * @var string <p>目录来源筛选，可选，取值: METALAKE / SETATS（非法取值报 InvalidParameterValue）。按语义模型主表（main_source_id 对应 t_source 行）的 table_type 过滤，与 SemanticModelVO.CatalogSource 归一规则一致：SETATS 仅匹配主表非直连且 table_type = 'SETATS' 的模型；METALAKE 匹配主表非直连且 table_type 非 'SETATS'（含存量空/脏 table_type 兜底）的模型；直连主表 / 无主表（含主表为逻辑视图）的模型不匹配任何 CatalogSource 筛选值。不传或空串表示不参与筛选</p>
     */
    public $CatalogSource;

    /**
     * @var boolean <p>仅筛选未关联任何业务域的语义模型，默认 false。模型标签未命中任何存活业务域标签。true 时忽略 DomainIdList（两者互斥）</p>
     */
    public $OrphanOnly;

    /**
     * @var array <p>业务域 ID 列表，按业务域筛选。传入后通过业务域关联的标签反查命中的语义模型 ID 集合，与入参的 IdList 取并集进行查询。业务域 ID 可通过 wedata 云 API 的 ListOntologyDomains 接口获取</p>
     */
    public $DomainIdList;

    /**
     * @var array <p>多字段排序参数列表，数组顺序即排序优先级，同一个 Name 不得重复。Name 当前仅支持 UpdateTime-按更新时间排序；Direction 取值：Asc-升序，Desc-降序。与 OrderByUpdateTime 同时传入时以 OrderBys 为准</p>
     */
    public $OrderBys;

    /**
     * @param string $WorkspaceId <p>工作空间ID</p>
     * @param array $IdList <p>模型ID列表，通过ListSemanticModels接口获取</p>
     * @param string $KeyWord <p>【已废弃，请改用 Keyword】为兼容存量调用方保留，与 Keyword 同时传时以 Keyword 为准</p><p>关键词</p>
     * @param string $Keyword <p>关键词</p><p>规范拼写，替代 KeyWord；与 KeyWord 同时传时以本字段为准</p>
     * @param array $OwnerList <p>负责人列表</p>
     * @param array $UpdateUserList <p>更新人列表</p>
     * @param string $StartUpdateTime <p>开始更新时间</p>
     * @param string $EndUpdateTime <p>结束更新时间</p>
     * @param array $MetadataStatusList <p>元数据状态列表</p>
     * @param string $OrderByUpdateTime <p>排序方式</p>
     * @param integer $PageNumber <p>页码</p><p>页码，从 1 开始</p>
     * @param integer $PageSize <p>每页大小</p><p>每页返回条数，取值范围 [10, 200]，默认 10</p>
     * @param string $DatasourceId <p>数据源 ID 筛选，关联 t_source.datasource_id（不传=不参与筛选），可通过ListConnections接口获取</p>
     * @param boolean $FilterNullDatasource <p>筛选未关联任何数据源的语义模型（DatasourceId 为空且 FilterNullDatasource=true 时生效）</p>
     * @param string $CatalogSource <p>目录来源筛选，可选，取值: METALAKE / SETATS（非法取值报 InvalidParameterValue）。按语义模型主表（main_source_id 对应 t_source 行）的 table_type 过滤，与 SemanticModelVO.CatalogSource 归一规则一致：SETATS 仅匹配主表非直连且 table_type = 'SETATS' 的模型；METALAKE 匹配主表非直连且 table_type 非 'SETATS'（含存量空/脏 table_type 兜底）的模型；直连主表 / 无主表（含主表为逻辑视图）的模型不匹配任何 CatalogSource 筛选值。不传或空串表示不参与筛选</p>
     * @param boolean $OrphanOnly <p>仅筛选未关联任何业务域的语义模型，默认 false。模型标签未命中任何存活业务域标签。true 时忽略 DomainIdList（两者互斥）</p>
     * @param array $DomainIdList <p>业务域 ID 列表，按业务域筛选。传入后通过业务域关联的标签反查命中的语义模型 ID 集合，与入参的 IdList 取并集进行查询。业务域 ID 可通过 wedata 云 API 的 ListOntologyDomains 接口获取</p>
     * @param array $OrderBys <p>多字段排序参数列表，数组顺序即排序优先级，同一个 Name 不得重复。Name 当前仅支持 UpdateTime-按更新时间排序；Direction 取值：Asc-升序，Desc-降序。与 OrderByUpdateTime 同时传入时以 OrderBys 为准</p>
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
        if (array_key_exists("WorkspaceId",$param) and $param["WorkspaceId"] !== null) {
            $this->WorkspaceId = $param["WorkspaceId"];
        }

        if (array_key_exists("IdList",$param) and $param["IdList"] !== null) {
            $this->IdList = $param["IdList"];
        }

        if (array_key_exists("KeyWord",$param) and $param["KeyWord"] !== null) {
            $this->KeyWord = $param["KeyWord"];
        }

        if (array_key_exists("Keyword",$param) and $param["Keyword"] !== null) {
            $this->Keyword = $param["Keyword"];
        }

        if (array_key_exists("OwnerList",$param) and $param["OwnerList"] !== null) {
            $this->OwnerList = $param["OwnerList"];
        }

        if (array_key_exists("UpdateUserList",$param) and $param["UpdateUserList"] !== null) {
            $this->UpdateUserList = $param["UpdateUserList"];
        }

        if (array_key_exists("StartUpdateTime",$param) and $param["StartUpdateTime"] !== null) {
            $this->StartUpdateTime = $param["StartUpdateTime"];
        }

        if (array_key_exists("EndUpdateTime",$param) and $param["EndUpdateTime"] !== null) {
            $this->EndUpdateTime = $param["EndUpdateTime"];
        }

        if (array_key_exists("MetadataStatusList",$param) and $param["MetadataStatusList"] !== null) {
            $this->MetadataStatusList = $param["MetadataStatusList"];
        }

        if (array_key_exists("OrderByUpdateTime",$param) and $param["OrderByUpdateTime"] !== null) {
            $this->OrderByUpdateTime = $param["OrderByUpdateTime"];
        }

        if (array_key_exists("PageNumber",$param) and $param["PageNumber"] !== null) {
            $this->PageNumber = $param["PageNumber"];
        }

        if (array_key_exists("PageSize",$param) and $param["PageSize"] !== null) {
            $this->PageSize = $param["PageSize"];
        }

        if (array_key_exists("DatasourceId",$param) and $param["DatasourceId"] !== null) {
            $this->DatasourceId = $param["DatasourceId"];
        }

        if (array_key_exists("FilterNullDatasource",$param) and $param["FilterNullDatasource"] !== null) {
            $this->FilterNullDatasource = $param["FilterNullDatasource"];
        }

        if (array_key_exists("CatalogSource",$param) and $param["CatalogSource"] !== null) {
            $this->CatalogSource = $param["CatalogSource"];
        }

        if (array_key_exists("OrphanOnly",$param) and $param["OrphanOnly"] !== null) {
            $this->OrphanOnly = $param["OrphanOnly"];
        }

        if (array_key_exists("DomainIdList",$param) and $param["DomainIdList"] !== null) {
            $this->DomainIdList = $param["DomainIdList"];
        }

        if (array_key_exists("OrderBys",$param) and $param["OrderBys"] !== null) {
            $this->OrderBys = [];
            foreach ($param["OrderBys"] as $key => $value){
                $obj = new OrderBy();
                $obj->deserialize($value);
                array_push($this->OrderBys, $obj);
            }
        }
    }
}
