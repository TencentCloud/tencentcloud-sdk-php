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
 * 资源绑定入参项。仅需传入 ResourceType 和 ResourceId；支持 TABLE、 SEMANTIC_MODEL、ENTITY、LOGICAL_VIEW，后端会按类型校验格式并反查对应上游资源。
 *
 * @method string getResourceType() 获取<p>资源类型枚举：TABLE=数据表；SEMANTIC_MODEL=指标模型；ENTITY=本体实体；LOGICAL_VIEW=逻辑视图。其他值返回 InvalidParameter.InvalidParameter。</p>
 * @method void setResourceType(string $ResourceType) 设置<p>资源类型枚举：TABLE=数据表；SEMANTIC_MODEL=指标模型；ENTITY=本体实体；LOGICAL_VIEW=逻辑视图。其他值返回 InvalidParameter.InvalidParameter。</p>
 * @method string getResourceId() 获取<p>资源稳定唯一标识。TABLE 时为 catalog.schema.table 三段全名；SEMANTIC_MODEL 时为指标模型 ID 字符串；ENTITY 时为实体名称，例如 order_entity；LOGICAL_VIEW 时为逻辑视图 ID 的 int64 字符串形式。</p>
 * @method void setResourceId(string $ResourceId) 设置<p>资源稳定唯一标识。TABLE 时为 catalog.schema.table 三段全名；SEMANTIC_MODEL 时为指标模型 ID 字符串；ENTITY 时为实体名称，例如 order_entity；LOGICAL_VIEW 时为逻辑视图 ID 的 int64 字符串形式。</p>
 * @method string getConnectionId() 获取<p>直连TABLE类型数据的数据源id，非直连TABLE此字段为空</p>
 * @method void setConnectionId(string $ConnectionId) 设置<p>直连TABLE类型数据的数据源id，非直连TABLE此字段为空</p>
 * @method boolean getIsExternal() 获取<p>判断是否是外部数据（联邦型/直连型）-表专用</p>
 * @method void setIsExternal(boolean $IsExternal) 设置<p>判断是否是外部数据（联邦型/直连型）-表专用</p>
 * @method string getCatalogSource() 获取<p>数据目录来源。METALAKE（专业版tclake）/ CONNECTION（分析版Linked Catalog）/ SETATS（Setats元数据）</p>
 * @method void setCatalogSource(string $CatalogSource) 设置<p>数据目录来源。METALAKE（专业版tclake）/ CONNECTION（分析版Linked Catalog）/ SETATS（Setats元数据）</p>
 */
class AnalysisSpaceResourceItem extends AbstractModel
{
    /**
     * @var string <p>资源类型枚举：TABLE=数据表；SEMANTIC_MODEL=指标模型；ENTITY=本体实体；LOGICAL_VIEW=逻辑视图。其他值返回 InvalidParameter.InvalidParameter。</p>
     */
    public $ResourceType;

    /**
     * @var string <p>资源稳定唯一标识。TABLE 时为 catalog.schema.table 三段全名；SEMANTIC_MODEL 时为指标模型 ID 字符串；ENTITY 时为实体名称，例如 order_entity；LOGICAL_VIEW 时为逻辑视图 ID 的 int64 字符串形式。</p>
     */
    public $ResourceId;

    /**
     * @var string <p>直连TABLE类型数据的数据源id，非直连TABLE此字段为空</p>
     */
    public $ConnectionId;

    /**
     * @var boolean <p>判断是否是外部数据（联邦型/直连型）-表专用</p>
     */
    public $IsExternal;

    /**
     * @var string <p>数据目录来源。METALAKE（专业版tclake）/ CONNECTION（分析版Linked Catalog）/ SETATS（Setats元数据）</p>
     */
    public $CatalogSource;

    /**
     * @param string $ResourceType <p>资源类型枚举：TABLE=数据表；SEMANTIC_MODEL=指标模型；ENTITY=本体实体；LOGICAL_VIEW=逻辑视图。其他值返回 InvalidParameter.InvalidParameter。</p>
     * @param string $ResourceId <p>资源稳定唯一标识。TABLE 时为 catalog.schema.table 三段全名；SEMANTIC_MODEL 时为指标模型 ID 字符串；ENTITY 时为实体名称，例如 order_entity；LOGICAL_VIEW 时为逻辑视图 ID 的 int64 字符串形式。</p>
     * @param string $ConnectionId <p>直连TABLE类型数据的数据源id，非直连TABLE此字段为空</p>
     * @param boolean $IsExternal <p>判断是否是外部数据（联邦型/直连型）-表专用</p>
     * @param string $CatalogSource <p>数据目录来源。METALAKE（专业版tclake）/ CONNECTION（分析版Linked Catalog）/ SETATS（Setats元数据）</p>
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
        if (array_key_exists("ResourceType",$param) and $param["ResourceType"] !== null) {
            $this->ResourceType = $param["ResourceType"];
        }

        if (array_key_exists("ResourceId",$param) and $param["ResourceId"] !== null) {
            $this->ResourceId = $param["ResourceId"];
        }

        if (array_key_exists("ConnectionId",$param) and $param["ConnectionId"] !== null) {
            $this->ConnectionId = $param["ConnectionId"];
        }

        if (array_key_exists("IsExternal",$param) and $param["IsExternal"] !== null) {
            $this->IsExternal = $param["IsExternal"];
        }

        if (array_key_exists("CatalogSource",$param) and $param["CatalogSource"] !== null) {
            $this->CatalogSource = $param["CatalogSource"];
        }
    }
}
