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
 * DescribeEvaluationJudgeAdjustmentScore请求参数结构体
 *
 * @method string getTiProjectId() 获取<p>TI工作空间ID</p><p>使用非默认空间必须填写工作空间ID，使用默认空间无需填写工作空间ID。</p>
 * @method void setTiProjectId(string $TiProjectId) 设置<p>TI工作空间ID</p><p>使用非默认空间必须填写工作空间ID，使用默认空间无需填写工作空间ID。</p>
 * @method EvaluationMetricConfig getUserMetrics() 获取调试评测指标配置
 * @method void setUserMetrics(EvaluationMetricConfig $UserMetrics) 设置调试评测指标配置
 * @method array getScoringInputs() 获取调试打分数据+推理结果组合的列表
 * @method void setScoringInputs(array $ScoringInputs) 设置调试打分数据+推理结果组合的列表
 * @method SimpleCFSConfig getDataset() 获取数据集详情
 * @method void setDataset(SimpleCFSConfig $Dataset) 设置数据集详情
 */
class DescribeEvaluationJudgeAdjustmentScoreRequest extends AbstractModel
{
    /**
     * @var string <p>TI工作空间ID</p><p>使用非默认空间必须填写工作空间ID，使用默认空间无需填写工作空间ID。</p>
     */
    public $TiProjectId;

    /**
     * @var EvaluationMetricConfig 调试评测指标配置
     */
    public $UserMetrics;

    /**
     * @var array 调试打分数据+推理结果组合的列表
     */
    public $ScoringInputs;

    /**
     * @var SimpleCFSConfig 数据集详情
     */
    public $Dataset;

    /**
     * @param string $TiProjectId <p>TI工作空间ID</p><p>使用非默认空间必须填写工作空间ID，使用默认空间无需填写工作空间ID。</p>
     * @param EvaluationMetricConfig $UserMetrics 调试评测指标配置
     * @param array $ScoringInputs 调试打分数据+推理结果组合的列表
     * @param SimpleCFSConfig $Dataset 数据集详情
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

        if (array_key_exists("UserMetrics",$param) and $param["UserMetrics"] !== null) {
            $this->UserMetrics = new EvaluationMetricConfig();
            $this->UserMetrics->deserialize($param["UserMetrics"]);
        }

        if (array_key_exists("ScoringInputs",$param) and $param["ScoringInputs"] !== null) {
            $this->ScoringInputs = [];
            foreach ($param["ScoringInputs"] as $key => $value){
                $obj = new ScoringInput();
                $obj->deserialize($value);
                array_push($this->ScoringInputs, $obj);
            }
        }

        if (array_key_exists("Dataset",$param) and $param["Dataset"] !== null) {
            $this->Dataset = new SimpleCFSConfig();
            $this->Dataset->deserialize($param["Dataset"]);
        }
    }
}
