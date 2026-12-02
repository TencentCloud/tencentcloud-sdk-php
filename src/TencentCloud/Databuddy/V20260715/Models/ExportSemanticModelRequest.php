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
 * ExportSemanticModel请求参数结构体
 *
 * @method string getWorkspaceId() 获取<p>工作空间ID</p>
 * @method void setWorkspaceId(string $WorkspaceId) 设置<p>工作空间ID</p>
 * @method string getSemanticModelId() 获取<p>语义模型 ID，可通过 ListSemanticModels 接口获取</p>
 * @method void setSemanticModelId(string $SemanticModelId) 设置<p>语义模型 ID，可通过 ListSemanticModels 接口获取</p>
 * @method string getMetricId() 获取<p>指标 ID，可通过 ListMetrics 接口获取</p>
 * @method void setMetricId(string $MetricId) 设置<p>指标 ID，可通过 ListMetrics 接口获取</p>
 * @method string getDimensionId() 获取<p>维度 ID，可通过 ListDimensions 接口获取</p>
 * @method void setDimensionId(string $DimensionId) 设置<p>维度 ID，可通过 ListDimensions 接口获取</p>
 * @method string getSemanticModelName() 获取<p>语义模型名称</p>
 * @method void setSemanticModelName(string $SemanticModelName) 设置<p>语义模型名称</p>
 * @method string getMetricName() 获取<p>指标名称</p>
 * @method void setMetricName(string $MetricName) 设置<p>指标名称</p>
 * @method string getDimensionName() 获取<p>维度名称</p>
 * @method void setDimensionName(string $DimensionName) 设置<p>维度名称</p>
 * @method string getEntityId() 获取<p>实体 ID，可通过 wedata 云 API 的 ListEntities 接口获取，也可改传 EntityName（实体英文名称）</p>
 * @method void setEntityId(string $EntityId) 设置<p>实体 ID，可通过 wedata 云 API 的 ListEntities 接口获取，也可改传 EntityName（实体英文名称）</p>
 * @method string getEntityName() 获取<p>实体名称</p>
 * @method void setEntityName(string $EntityName) 设置<p>实体名称</p>
 */
class ExportSemanticModelRequest extends AbstractModel
{
    /**
     * @var string <p>工作空间ID</p>
     */
    public $WorkspaceId;

    /**
     * @var string <p>语义模型 ID，可通过 ListSemanticModels 接口获取</p>
     */
    public $SemanticModelId;

    /**
     * @var string <p>指标 ID，可通过 ListMetrics 接口获取</p>
     */
    public $MetricId;

    /**
     * @var string <p>维度 ID，可通过 ListDimensions 接口获取</p>
     */
    public $DimensionId;

    /**
     * @var string <p>语义模型名称</p>
     */
    public $SemanticModelName;

    /**
     * @var string <p>指标名称</p>
     */
    public $MetricName;

    /**
     * @var string <p>维度名称</p>
     */
    public $DimensionName;

    /**
     * @var string <p>实体 ID，可通过 wedata 云 API 的 ListEntities 接口获取，也可改传 EntityName（实体英文名称）</p>
     */
    public $EntityId;

    /**
     * @var string <p>实体名称</p>
     */
    public $EntityName;

    /**
     * @param string $WorkspaceId <p>工作空间ID</p>
     * @param string $SemanticModelId <p>语义模型 ID，可通过 ListSemanticModels 接口获取</p>
     * @param string $MetricId <p>指标 ID，可通过 ListMetrics 接口获取</p>
     * @param string $DimensionId <p>维度 ID，可通过 ListDimensions 接口获取</p>
     * @param string $SemanticModelName <p>语义模型名称</p>
     * @param string $MetricName <p>指标名称</p>
     * @param string $DimensionName <p>维度名称</p>
     * @param string $EntityId <p>实体 ID，可通过 wedata 云 API 的 ListEntities 接口获取，也可改传 EntityName（实体英文名称）</p>
     * @param string $EntityName <p>实体名称</p>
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

        if (array_key_exists("SemanticModelId",$param) and $param["SemanticModelId"] !== null) {
            $this->SemanticModelId = $param["SemanticModelId"];
        }

        if (array_key_exists("MetricId",$param) and $param["MetricId"] !== null) {
            $this->MetricId = $param["MetricId"];
        }

        if (array_key_exists("DimensionId",$param) and $param["DimensionId"] !== null) {
            $this->DimensionId = $param["DimensionId"];
        }

        if (array_key_exists("SemanticModelName",$param) and $param["SemanticModelName"] !== null) {
            $this->SemanticModelName = $param["SemanticModelName"];
        }

        if (array_key_exists("MetricName",$param) and $param["MetricName"] !== null) {
            $this->MetricName = $param["MetricName"];
        }

        if (array_key_exists("DimensionName",$param) and $param["DimensionName"] !== null) {
            $this->DimensionName = $param["DimensionName"];
        }

        if (array_key_exists("EntityId",$param) and $param["EntityId"] !== null) {
            $this->EntityId = $param["EntityId"];
        }

        if (array_key_exists("EntityName",$param) and $param["EntityName"] !== null) {
            $this->EntityName = $param["EntityName"];
        }
    }
}
