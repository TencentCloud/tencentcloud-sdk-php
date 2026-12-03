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
 * 模型性能评测配置
 *
 * @method string getName() 获取<p>性能评测配置名称</p>
 * @method void setName(string $Name) 设置<p>性能评测配置名称</p>
 * @method string getMode() 获取<p>性能评测模式</p>
 * @method void setMode(string $Mode) 设置<p>性能评测模式</p>
 * @method ConcurrencyTestConfig getConcurrencyTestConfig() 获取<p>多并发模式配置</p>
 * @method void setConcurrencyTestConfig(ConcurrencyTestConfig $ConcurrencyTestConfig) 设置<p>多并发模式配置</p>
 * @method CapacityProbingConfig getCapacityProbeConfig() 获取<p>容量探测配置</p>
 * @method void setCapacityProbeConfig(CapacityProbingConfig $CapacityProbeConfig) 设置<p>容量探测配置</p>
 * @method array getObservedMetrics() 获取<p>指标名列表</p>
 * @method void setObservedMetrics(array $ObservedMetrics) 设置<p>指标名列表</p>
 * @method EvaluationSet getEvaluationSet() 获取<p>评测集</p>
 * @method void setEvaluationSet(EvaluationSet $EvaluationSet) 设置<p>评测集</p>
 * @method string getDatasetSource() 获取<p>评测集来源</p>
 * @method void setDatasetSource(string $DatasetSource) 设置<p>评测集来源</p>
 * @method string getTokenizerPath() 获取<p>Tokenizer路径</p>
 * @method void setTokenizerPath(string $TokenizerPath) 设置<p>Tokenizer路径</p>
 * @method string getInferenceParams() 获取<p>推理超参</p>
 * @method void setInferenceParams(string $InferenceParams) 设置<p>推理超参</p>
 * @method LogReplayConfig getLogReplayConfig() 获取CLS 日志数据回放模式配置 【后端校验】Mode = LOG_REPLAY 时必填
 * @method void setLogReplayConfig(LogReplayConfig $LogReplayConfig) 设置CLS 日志数据回放模式配置 【后端校验】Mode = LOG_REPLAY 时必填
 */
class PerformanceEvaluationConfig extends AbstractModel
{
    /**
     * @var string <p>性能评测配置名称</p>
     */
    public $Name;

    /**
     * @var string <p>性能评测模式</p>
     */
    public $Mode;

    /**
     * @var ConcurrencyTestConfig <p>多并发模式配置</p>
     */
    public $ConcurrencyTestConfig;

    /**
     * @var CapacityProbingConfig <p>容量探测配置</p>
     */
    public $CapacityProbeConfig;

    /**
     * @var array <p>指标名列表</p>
     */
    public $ObservedMetrics;

    /**
     * @var EvaluationSet <p>评测集</p>
     */
    public $EvaluationSet;

    /**
     * @var string <p>评测集来源</p>
     */
    public $DatasetSource;

    /**
     * @var string <p>Tokenizer路径</p>
     */
    public $TokenizerPath;

    /**
     * @var string <p>推理超参</p>
     */
    public $InferenceParams;

    /**
     * @var LogReplayConfig CLS 日志数据回放模式配置 【后端校验】Mode = LOG_REPLAY 时必填
     */
    public $LogReplayConfig;

    /**
     * @param string $Name <p>性能评测配置名称</p>
     * @param string $Mode <p>性能评测模式</p>
     * @param ConcurrencyTestConfig $ConcurrencyTestConfig <p>多并发模式配置</p>
     * @param CapacityProbingConfig $CapacityProbeConfig <p>容量探测配置</p>
     * @param array $ObservedMetrics <p>指标名列表</p>
     * @param EvaluationSet $EvaluationSet <p>评测集</p>
     * @param string $DatasetSource <p>评测集来源</p>
     * @param string $TokenizerPath <p>Tokenizer路径</p>
     * @param string $InferenceParams <p>推理超参</p>
     * @param LogReplayConfig $LogReplayConfig CLS 日志数据回放模式配置 【后端校验】Mode = LOG_REPLAY 时必填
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
        if (array_key_exists("Name",$param) and $param["Name"] !== null) {
            $this->Name = $param["Name"];
        }

        if (array_key_exists("Mode",$param) and $param["Mode"] !== null) {
            $this->Mode = $param["Mode"];
        }

        if (array_key_exists("ConcurrencyTestConfig",$param) and $param["ConcurrencyTestConfig"] !== null) {
            $this->ConcurrencyTestConfig = new ConcurrencyTestConfig();
            $this->ConcurrencyTestConfig->deserialize($param["ConcurrencyTestConfig"]);
        }

        if (array_key_exists("CapacityProbeConfig",$param) and $param["CapacityProbeConfig"] !== null) {
            $this->CapacityProbeConfig = new CapacityProbingConfig();
            $this->CapacityProbeConfig->deserialize($param["CapacityProbeConfig"]);
        }

        if (array_key_exists("ObservedMetrics",$param) and $param["ObservedMetrics"] !== null) {
            $this->ObservedMetrics = $param["ObservedMetrics"];
        }

        if (array_key_exists("EvaluationSet",$param) and $param["EvaluationSet"] !== null) {
            $this->EvaluationSet = new EvaluationSet();
            $this->EvaluationSet->deserialize($param["EvaluationSet"]);
        }

        if (array_key_exists("DatasetSource",$param) and $param["DatasetSource"] !== null) {
            $this->DatasetSource = $param["DatasetSource"];
        }

        if (array_key_exists("TokenizerPath",$param) and $param["TokenizerPath"] !== null) {
            $this->TokenizerPath = $param["TokenizerPath"];
        }

        if (array_key_exists("InferenceParams",$param) and $param["InferenceParams"] !== null) {
            $this->InferenceParams = $param["InferenceParams"];
        }

        if (array_key_exists("LogReplayConfig",$param) and $param["LogReplayConfig"] !== null) {
            $this->LogReplayConfig = new LogReplayConfig();
            $this->LogReplayConfig->deserialize($param["LogReplayConfig"]);
        }
    }
}
