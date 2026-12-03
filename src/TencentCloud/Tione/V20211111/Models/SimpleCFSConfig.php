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
 * 评测CFS数据结构
 *
 * @method string getId() 获取<p>cfs的实例的ID</p>
 * @method void setId(string $Id) 设置<p>cfs的实例的ID</p>
 * @method string getPath() 获取<p>存储的路径</p>
 * @method void setPath(string $Path) 设置<p>存储的路径</p>
 * @method string getType() 获取<p>评测集类型</p>
 * @method void setType(string $Type) 设置<p>评测集类型</p>
 * @method string getName() 获取<p>评测集名称</p>
 * @method void setName(string $Name) 设置<p>评测集名称</p>
 * @method string getInferParam() 获取<p>本评测集使用时的推理参数</p>
 * @method void setInferParam(string $InferParam) 设置<p>本评测集使用时的推理参数</p>
 * @method array getJudgingFrameworkEnvs() 获取<p>裁判模型打分代码环境变量</p>
 * @method void setJudgingFrameworkEnvs(array $JudgingFrameworkEnvs) 设置<p>裁判模型打分代码环境变量</p>
 * @method string getDatasetMetricsId() 获取<p>数据集-指标配置的ID（非内置评测集必传）</p>
 * @method void setDatasetMetricsId(string $DatasetMetricsId) 设置<p>数据集-指标配置的ID（非内置评测集必传）</p>
 * @method array getMetricNames() 获取<p>本数据集已配置的指标的指标名：后端返回用</p>
 * @method void setMetricNames(array $MetricNames) 设置<p>本数据集已配置的指标的指标名：后端返回用</p>
 * @method CosPathInfo getCosPathInfo() 获取<p>COS物料</p>
 * @method void setCosPathInfo(CosPathInfo $CosPathInfo) 设置<p>COS物料</p>
 * @method array getInferredForModels() 获取<p>评测集包含推理结果的模型名称</p>
 * @method void setInferredForModels(array $InferredForModels) 设置<p>评测集包含推理结果的模型名称</p>
 * @method EvaluationCustomSpec getCustomSpec() 获取<p>自定义评测任务配置</p>
 * @method void setCustomSpec(EvaluationCustomSpec $CustomSpec) 设置<p>自定义评测任务配置</p>
 * @method array getFileRelativePaths() 获取<p>待评测的文件名，为空默认为评测目录下所有文件</p>
 * @method void setFileRelativePaths(array $FileRelativePaths) 设置<p>待评测的文件名，为空默认为评测目录下所有文件</p>
 * @method GooseFS getGooseFSSource() 获取<p>GooseFS配置</p>
 * @method void setGooseFSSource(GooseFS $GooseFSSource) 设置<p>GooseFS配置</p>
 * @method GooseFSx getGooseFSx() 获取GooseFSx 配置
 * @method void setGooseFSx(GooseFSx $GooseFSx) 设置GooseFSx 配置
 * @method string getGooseFSxClientClusterId() 获取GooseFSx 客户端集群 ID
 * @method void setGooseFSxClientClusterId(string $GooseFSxClientClusterId) 设置GooseFSx 客户端集群 ID
 * @method LogPullConfig getLogPullConfig() 获取CLS 日志数据拉取配置 【后端校验】Type = `CLS_LOG` 时必填；拉取结果保存到本 Input 的 CosPathInfo
 * @method void setLogPullConfig(LogPullConfig $LogPullConfig) 设置CLS 日志数据拉取配置 【后端校验】Type = `CLS_LOG` 时必填；拉取结果保存到本 Input 的 CosPathInfo
 * @method string getLogPullTargetStorageType() 获取CLS 日志数据拉取目标存储类型 【后端校验】Type = `CLS_LOG` 时必填
 * @method void setLogPullTargetStorageType(string $LogPullTargetStorageType) 设置CLS 日志数据拉取目标存储类型 【后端校验】Type = `CLS_LOG` 时必填
 */
class SimpleCFSConfig extends AbstractModel
{
    /**
     * @var string <p>cfs的实例的ID</p>
     */
    public $Id;

    /**
     * @var string <p>存储的路径</p>
     */
    public $Path;

    /**
     * @var string <p>评测集类型</p>
     */
    public $Type;

    /**
     * @var string <p>评测集名称</p>
     */
    public $Name;

    /**
     * @var string <p>本评测集使用时的推理参数</p>
     */
    public $InferParam;

    /**
     * @var array <p>裁判模型打分代码环境变量</p>
     */
    public $JudgingFrameworkEnvs;

    /**
     * @var string <p>数据集-指标配置的ID（非内置评测集必传）</p>
     */
    public $DatasetMetricsId;

    /**
     * @var array <p>本数据集已配置的指标的指标名：后端返回用</p>
     */
    public $MetricNames;

    /**
     * @var CosPathInfo <p>COS物料</p>
     */
    public $CosPathInfo;

    /**
     * @var array <p>评测集包含推理结果的模型名称</p>
     */
    public $InferredForModels;

    /**
     * @var EvaluationCustomSpec <p>自定义评测任务配置</p>
     */
    public $CustomSpec;

    /**
     * @var array <p>待评测的文件名，为空默认为评测目录下所有文件</p>
     */
    public $FileRelativePaths;

    /**
     * @var GooseFS <p>GooseFS配置</p>
     */
    public $GooseFSSource;

    /**
     * @var GooseFSx GooseFSx 配置
     */
    public $GooseFSx;

    /**
     * @var string GooseFSx 客户端集群 ID
     */
    public $GooseFSxClientClusterId;

    /**
     * @var LogPullConfig CLS 日志数据拉取配置 【后端校验】Type = `CLS_LOG` 时必填；拉取结果保存到本 Input 的 CosPathInfo
     */
    public $LogPullConfig;

    /**
     * @var string CLS 日志数据拉取目标存储类型 【后端校验】Type = `CLS_LOG` 时必填
     */
    public $LogPullTargetStorageType;

    /**
     * @param string $Id <p>cfs的实例的ID</p>
     * @param string $Path <p>存储的路径</p>
     * @param string $Type <p>评测集类型</p>
     * @param string $Name <p>评测集名称</p>
     * @param string $InferParam <p>本评测集使用时的推理参数</p>
     * @param array $JudgingFrameworkEnvs <p>裁判模型打分代码环境变量</p>
     * @param string $DatasetMetricsId <p>数据集-指标配置的ID（非内置评测集必传）</p>
     * @param array $MetricNames <p>本数据集已配置的指标的指标名：后端返回用</p>
     * @param CosPathInfo $CosPathInfo <p>COS物料</p>
     * @param array $InferredForModels <p>评测集包含推理结果的模型名称</p>
     * @param EvaluationCustomSpec $CustomSpec <p>自定义评测任务配置</p>
     * @param array $FileRelativePaths <p>待评测的文件名，为空默认为评测目录下所有文件</p>
     * @param GooseFS $GooseFSSource <p>GooseFS配置</p>
     * @param GooseFSx $GooseFSx GooseFSx 配置
     * @param string $GooseFSxClientClusterId GooseFSx 客户端集群 ID
     * @param LogPullConfig $LogPullConfig CLS 日志数据拉取配置 【后端校验】Type = `CLS_LOG` 时必填；拉取结果保存到本 Input 的 CosPathInfo
     * @param string $LogPullTargetStorageType CLS 日志数据拉取目标存储类型 【后端校验】Type = `CLS_LOG` 时必填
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

        if (array_key_exists("Path",$param) and $param["Path"] !== null) {
            $this->Path = $param["Path"];
        }

        if (array_key_exists("Type",$param) and $param["Type"] !== null) {
            $this->Type = $param["Type"];
        }

        if (array_key_exists("Name",$param) and $param["Name"] !== null) {
            $this->Name = $param["Name"];
        }

        if (array_key_exists("InferParam",$param) and $param["InferParam"] !== null) {
            $this->InferParam = $param["InferParam"];
        }

        if (array_key_exists("JudgingFrameworkEnvs",$param) and $param["JudgingFrameworkEnvs"] !== null) {
            $this->JudgingFrameworkEnvs = [];
            foreach ($param["JudgingFrameworkEnvs"] as $key => $value){
                $obj = new EvaluationFrameworkEnv();
                $obj->deserialize($value);
                array_push($this->JudgingFrameworkEnvs, $obj);
            }
        }

        if (array_key_exists("DatasetMetricsId",$param) and $param["DatasetMetricsId"] !== null) {
            $this->DatasetMetricsId = $param["DatasetMetricsId"];
        }

        if (array_key_exists("MetricNames",$param) and $param["MetricNames"] !== null) {
            $this->MetricNames = $param["MetricNames"];
        }

        if (array_key_exists("CosPathInfo",$param) and $param["CosPathInfo"] !== null) {
            $this->CosPathInfo = new CosPathInfo();
            $this->CosPathInfo->deserialize($param["CosPathInfo"]);
        }

        if (array_key_exists("InferredForModels",$param) and $param["InferredForModels"] !== null) {
            $this->InferredForModels = $param["InferredForModels"];
        }

        if (array_key_exists("CustomSpec",$param) and $param["CustomSpec"] !== null) {
            $this->CustomSpec = new EvaluationCustomSpec();
            $this->CustomSpec->deserialize($param["CustomSpec"]);
        }

        if (array_key_exists("FileRelativePaths",$param) and $param["FileRelativePaths"] !== null) {
            $this->FileRelativePaths = $param["FileRelativePaths"];
        }

        if (array_key_exists("GooseFSSource",$param) and $param["GooseFSSource"] !== null) {
            $this->GooseFSSource = new GooseFS();
            $this->GooseFSSource->deserialize($param["GooseFSSource"]);
        }

        if (array_key_exists("GooseFSx",$param) and $param["GooseFSx"] !== null) {
            $this->GooseFSx = new GooseFSx();
            $this->GooseFSx->deserialize($param["GooseFSx"]);
        }

        if (array_key_exists("GooseFSxClientClusterId",$param) and $param["GooseFSxClientClusterId"] !== null) {
            $this->GooseFSxClientClusterId = $param["GooseFSxClientClusterId"];
        }

        if (array_key_exists("LogPullConfig",$param) and $param["LogPullConfig"] !== null) {
            $this->LogPullConfig = new LogPullConfig();
            $this->LogPullConfig->deserialize($param["LogPullConfig"]);
        }

        if (array_key_exists("LogPullTargetStorageType",$param) and $param["LogPullTargetStorageType"] !== null) {
            $this->LogPullTargetStorageType = $param["LogPullTargetStorageType"];
        }
    }
}
