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
 * AutoML配置（仅 Type 为 CLASSIFICATION/REGRESSION/FORECASTING 时需要）。未传时默认值：MaxRuntimeMinutes=60、MaxRunCount=100、MaxConcurrency=1；EvaluationMetric 与 SearchSpace 的默认值见字段说明
 *
 * @method string getEvaluationMetric() 获取评估指标（必填）。取值范围随实验类型不同：CLASSIFICATION：auto/f1/log_loss/precision/accuracy/roc_auc/rmse/mae（默认 auto，等价 log_loss）；REGRESSION：auto/deviance/rmse/mae/r2/mse（默认 auto，等价 deviance）；FORECASTING：smape/mse/rmse/mae/mdape（默认 smape）
 * @method void setEvaluationMetric(string $EvaluationMetric) 设置评估指标（必填）。取值范围随实验类型不同：CLASSIFICATION：auto/f1/log_loss/precision/accuracy/roc_auc/rmse/mae（默认 auto，等价 log_loss）；REGRESSION：auto/deviance/rmse/mae/r2/mse（默认 auto，等价 deviance）；FORECASTING：smape/mse/rmse/mae/mdape（默认 smape）
 * @method array getSearchSpace() 获取搜索空间算法框架列表（必填）。取值范围随实验类型不同：CLASSIFICATION、REGRESSION：sklearn/xgboost/lightgbm；FORECASTING：Prophet/ARIMA/Deep-AR。未传或为空时默认使用该实验类型支持的全部算法
 * @method void setSearchSpace(array $SearchSpace) 设置搜索空间算法框架列表（必填）。取值范围随实验类型不同：CLASSIFICATION、REGRESSION：sklearn/xgboost/lightgbm；FORECASTING：Prophet/ARIMA/Deep-AR。未传或为空时默认使用该实验类型支持的全部算法
 * @method integer getMaxRuntimeMinutes() 获取最大运行时间（分钟），默认60
 * @method void setMaxRuntimeMinutes(integer $MaxRuntimeMinutes) 设置最大运行时间（分钟），默认60
 * @method integer getMaxRunCount() 获取最大运行次数，默认100
 * @method void setMaxRunCount(integer $MaxRunCount) 设置最大运行次数，默认100
 * @method integer getMaxConcurrency() 获取最大运行并发，默认1，最大100
 * @method void setMaxConcurrency(integer $MaxConcurrency) 设置最大运行并发，默认1，最大100
 */
class AutoMlConf extends AbstractModel
{
    /**
     * @var string 评估指标（必填）。取值范围随实验类型不同：CLASSIFICATION：auto/f1/log_loss/precision/accuracy/roc_auc/rmse/mae（默认 auto，等价 log_loss）；REGRESSION：auto/deviance/rmse/mae/r2/mse（默认 auto，等价 deviance）；FORECASTING：smape/mse/rmse/mae/mdape（默认 smape）
     */
    public $EvaluationMetric;

    /**
     * @var array 搜索空间算法框架列表（必填）。取值范围随实验类型不同：CLASSIFICATION、REGRESSION：sklearn/xgboost/lightgbm；FORECASTING：Prophet/ARIMA/Deep-AR。未传或为空时默认使用该实验类型支持的全部算法
     */
    public $SearchSpace;

    /**
     * @var integer 最大运行时间（分钟），默认60
     */
    public $MaxRuntimeMinutes;

    /**
     * @var integer 最大运行次数，默认100
     */
    public $MaxRunCount;

    /**
     * @var integer 最大运行并发，默认1，最大100
     */
    public $MaxConcurrency;

    /**
     * @param string $EvaluationMetric 评估指标（必填）。取值范围随实验类型不同：CLASSIFICATION：auto/f1/log_loss/precision/accuracy/roc_auc/rmse/mae（默认 auto，等价 log_loss）；REGRESSION：auto/deviance/rmse/mae/r2/mse（默认 auto，等价 deviance）；FORECASTING：smape/mse/rmse/mae/mdape（默认 smape）
     * @param array $SearchSpace 搜索空间算法框架列表（必填）。取值范围随实验类型不同：CLASSIFICATION、REGRESSION：sklearn/xgboost/lightgbm；FORECASTING：Prophet/ARIMA/Deep-AR。未传或为空时默认使用该实验类型支持的全部算法
     * @param integer $MaxRuntimeMinutes 最大运行时间（分钟），默认60
     * @param integer $MaxRunCount 最大运行次数，默认100
     * @param integer $MaxConcurrency 最大运行并发，默认1，最大100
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
        if (array_key_exists("EvaluationMetric",$param) and $param["EvaluationMetric"] !== null) {
            $this->EvaluationMetric = $param["EvaluationMetric"];
        }

        if (array_key_exists("SearchSpace",$param) and $param["SearchSpace"] !== null) {
            $this->SearchSpace = $param["SearchSpace"];
        }

        if (array_key_exists("MaxRuntimeMinutes",$param) and $param["MaxRuntimeMinutes"] !== null) {
            $this->MaxRuntimeMinutes = $param["MaxRuntimeMinutes"];
        }

        if (array_key_exists("MaxRunCount",$param) and $param["MaxRunCount"] !== null) {
            $this->MaxRunCount = $param["MaxRunCount"];
        }

        if (array_key_exists("MaxConcurrency",$param) and $param["MaxConcurrency"] !== null) {
            $this->MaxConcurrency = $param["MaxConcurrency"];
        }
    }
}
