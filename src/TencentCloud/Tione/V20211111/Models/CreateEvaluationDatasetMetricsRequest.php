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
namespace TencentCloud\Tione\V20211111\Models;
use TencentCloud\Common\AbstractModel;

/**
 * CreateEvaluationDatasetMetrics请求参数结构体
 *
 * @method string getTiProjectId() 获取<p>TI工作空间ID</p><p>使用非默认空间必须填写工作空间ID，使用默认空间无需填写工作空间ID。</p>
 * @method void setTiProjectId(string $TiProjectId) 设置<p>TI工作空间ID</p><p>使用非默认空间必须填写工作空间ID，使用默认空间无需填写工作空间ID。</p>
 * @method string getDatasetMetricsId() 获取ID指标和数据集
 * @method void setDatasetMetricsId(string $DatasetMetricsId) 设置ID指标和数据集
 * @method array getUserMetrics() 获取该数据集包含的指标配置
 * @method void setUserMetrics(array $UserMetrics) 设置该数据集包含的指标配置
 */
class CreateEvaluationDatasetMetricsRequest extends AbstractModel
{
    /**
     * @var string <p>TI工作空间ID</p><p>使用非默认空间必须填写工作空间ID，使用默认空间无需填写工作空间ID。</p>
     */
    public $TiProjectId;

    /**
     * @var string ID指标和数据集
     */
    public $DatasetMetricsId;

    /**
     * @var array 该数据集包含的指标配置
     */
    public $UserMetrics;

    /**
     * @param string $TiProjectId <p>TI工作空间ID</p><p>使用非默认空间必须填写工作空间ID，使用默认空间无需填写工作空间ID。</p>
     * @param string $DatasetMetricsId ID指标和数据集
     * @param array $UserMetrics 该数据集包含的指标配置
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
        if (array_key_exists("TiProjectId",$param) and $param["TiProjectId"] !== null) {
            $this->TiProjectId = $param["TiProjectId"];
        }

        if (array_key_exists("DatasetMetricsId",$param) and $param["DatasetMetricsId"] !== null) {
            $this->DatasetMetricsId = $param["DatasetMetricsId"];
        }

        if (array_key_exists("UserMetrics",$param) and $param["UserMetrics"] !== null) {
            $this->UserMetrics = [];
            foreach ($param["UserMetrics"] as $key => $value){
                $obj = new EvaluationMetricConfig();
                $obj->deserialize($value);
                array_push($this->UserMetrics, $obj);
            }
        }
    }
}
