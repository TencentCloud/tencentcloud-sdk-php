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
 * EvalModel
 *
 * @method SimpleCFSConfig getModelCFSConfig() 获取<p>模型通过CFS路径指定</p>
 * @method void setModelCFSConfig(SimpleCFSConfig $ModelCFSConfig) 设置<p>模型通过CFS路径指定</p>
 * @method PublicAlgo getPublicAlgo() 获取<p>内置大模型</p>
 * @method void setPublicAlgo(PublicAlgo $PublicAlgo) 设置<p>内置大模型</p>
 * @method string getInferParam() 获取<p>推理超参</p>
 * @method void setInferParam(string $InferParam) 设置<p>推理超参</p>
 * @method string getModelServiceCommand() 获取<p>推理服务启动参数</p>
 * @method void setModelServiceCommand(string $ModelServiceCommand) 设置<p>推理服务启动参数</p>
 * @method array getModelServiceEnvs() 获取<p>推理服务环境变量</p>
 * @method void setModelServiceEnvs(array $ModelServiceEnvs) 设置<p>推理服务环境变量</p>
 * @method array getEvaluationFrameworkEnvs() 获取<p>评测脚本环境变量</p>
 * @method void setEvaluationFrameworkEnvs(array $EvaluationFrameworkEnvs) 设置<p>评测脚本环境变量</p>
 * @method string getSystemPrompt() 获取<p>评测 system prompt</p>
 * @method void setSystemPrompt(string $SystemPrompt) 设置<p>评测 system prompt</p>
 * @method string getName() 获取<p>模型名称（如果有）</p>
 * @method void setName(string $Name) 设置<p>模型名称（如果有）</p>
 * @method ModelServiceAPIInfo getModelServiceAPIInfo() 获取<p>模型服务调用信息</p>
 * @method void setModelServiceAPIInfo(ModelServiceAPIInfo $ModelServiceAPIInfo) 设置<p>模型服务调用信息</p>
 * @method ThirdPartyAPIInfo getThirdPartyAPIInfo() 获取<p>第三方API调用信息</p>
 * @method void setThirdPartyAPIInfo(ThirdPartyAPIInfo $ThirdPartyAPIInfo) 设置<p>第三方API调用信息</p>
 * @method PublicDataSourceFS getPublicDataSource() 获取<p>数据源</p>
 * @method void setPublicDataSource(PublicDataSourceFS $PublicDataSource) 设置<p>数据源</p>
 * @method GooseFSx getGooseFSx() 获取<p>GooseFSx文件系统配置</p>
 * @method void setGooseFSx(GooseFSx $GooseFSx) 设置<p>GooseFSx文件系统配置</p>
 * @method CosPathInfo getCosPathInfo() 获取<p>COS物料</p>
 * @method void setCosPathInfo(CosPathInfo $CosPathInfo) 设置<p>COS物料</p>
 * @method InferredResultsAsModel getInferredResultsAsModel() 获取<p>评测集中推理结果作为模型的输出</p>
 * @method void setInferredResultsAsModel(InferredResultsAsModel $InferredResultsAsModel) 设置<p>评测集中推理结果作为模型的输出</p>
 * @method array getMetricsReuseSpecs() 获取<p>指标复用的配置</p>
 * @method void setMetricsReuseSpecs(array $MetricsReuseSpecs) 设置<p>指标复用的配置</p>
 * @method ImageInfo getModelServiceImageInfo() 获取<p>推理服务的镜像</p>
 * @method void setModelServiceImageInfo(ImageInfo $ModelServiceImageInfo) 设置<p>推理服务的镜像</p>
 * @method GooseFS getGooseFSSource() 获取<p>GooseFS配置</p>
 * @method void setGooseFSSource(GooseFS $GooseFSSource) 设置<p>GooseFS配置</p>
 * @method array getBaselineIdList() 获取本模型在本次评测中关联的基线标准 ID；填写时校验基线是否存在
 * @method void setBaselineIdList(array $BaselineIdList) 设置本模型在本次评测中关联的基线标准 ID；填写时校验基线是否存在
 * @method string getSupplierName() 获取供应商名称；MANAGED 模式可不传，由后端从配置覆盖
 * @method void setSupplierName(string $SupplierName) 设置供应商名称；MANAGED 模式可不传，由后端从配置覆盖
 * @method string getGooseFSxClientClusterId() 获取GooseFSx 客户端集群 ID；PublicDataSource 底层为 GooseFSx 时填写，与训练保持一致
 * @method void setGooseFSxClientClusterId(string $GooseFSxClientClusterId) 设置GooseFSx 客户端集群 ID；PublicDataSource 底层为 GooseFSx 时填写，与训练保持一致
 * @method string getVersion() 获取模型版本；历史数据和非页面调用允许为空
 * @method void setVersion(string $Version) 设置模型版本；历史数据和非页面调用允许为空
 * @method string getGPUType() 获取模型卡型；历史数据和非页面调用允许为空
 * @method void setGPUType(string $GPUType) 设置模型卡型；历史数据和非页面调用允许为空
 * @method string getModelSource() 获取模型信息来源；空字符串兼容历史调用；MANAGED 仅支持效果评测和性能评测
 * @method void setModelSource(string $ModelSource) 设置模型信息来源；空字符串兼容历史调用；MANAGED 仅支持效果评测和性能评测
 * @method string getEvaluationModelInfoId() 获取配置管理中的模型 ID；MANAGED 时与 SupplierId 同时必填
 * @method void setEvaluationModelInfoId(string $EvaluationModelInfoId) 设置配置管理中的模型 ID；MANAGED 时与 SupplierId 同时必填
 * @method string getSupplierId() 获取配置管理中的供应商 ID；MANAGED 时与 EvaluationModelInfoId 同时必填 MANAGED 模式下，后端使用配置覆盖 Name、Version、GPUType、SupplierName 和 ThirdPartyAPIInfo
 * @method void setSupplierId(string $SupplierId) 设置配置管理中的供应商 ID；MANAGED 时与 EvaluationModelInfoId 同时必填 MANAGED 模式下，后端使用配置覆盖 Name、Version、GPUType、SupplierName 和 ThirdPartyAPIInfo
 */
class EvalModel extends AbstractModel
{
    /**
     * @var SimpleCFSConfig <p>模型通过CFS路径指定</p>
     */
    public $ModelCFSConfig;

    /**
     * @var PublicAlgo <p>内置大模型</p>
     */
    public $PublicAlgo;

    /**
     * @var string <p>推理超参</p>
     */
    public $InferParam;

    /**
     * @var string <p>推理服务启动参数</p>
     */
    public $ModelServiceCommand;

    /**
     * @var array <p>推理服务环境变量</p>
     */
    public $ModelServiceEnvs;

    /**
     * @var array <p>评测脚本环境变量</p>
     */
    public $EvaluationFrameworkEnvs;

    /**
     * @var string <p>评测 system prompt</p>
     */
    public $SystemPrompt;

    /**
     * @var string <p>模型名称（如果有）</p>
     */
    public $Name;

    /**
     * @var ModelServiceAPIInfo <p>模型服务调用信息</p>
     */
    public $ModelServiceAPIInfo;

    /**
     * @var ThirdPartyAPIInfo <p>第三方API调用信息</p>
     */
    public $ThirdPartyAPIInfo;

    /**
     * @var PublicDataSourceFS <p>数据源</p>
     */
    public $PublicDataSource;

    /**
     * @var GooseFSx <p>GooseFSx文件系统配置</p>
     */
    public $GooseFSx;

    /**
     * @var CosPathInfo <p>COS物料</p>
     */
    public $CosPathInfo;

    /**
     * @var InferredResultsAsModel <p>评测集中推理结果作为模型的输出</p>
     */
    public $InferredResultsAsModel;

    /**
     * @var array <p>指标复用的配置</p>
     */
    public $MetricsReuseSpecs;

    /**
     * @var ImageInfo <p>推理服务的镜像</p>
     */
    public $ModelServiceImageInfo;

    /**
     * @var GooseFS <p>GooseFS配置</p>
     */
    public $GooseFSSource;

    /**
     * @var array 本模型在本次评测中关联的基线标准 ID；填写时校验基线是否存在
     */
    public $BaselineIdList;

    /**
     * @var string 供应商名称；MANAGED 模式可不传，由后端从配置覆盖
     */
    public $SupplierName;

    /**
     * @var string GooseFSx 客户端集群 ID；PublicDataSource 底层为 GooseFSx 时填写，与训练保持一致
     */
    public $GooseFSxClientClusterId;

    /**
     * @var string 模型版本；历史数据和非页面调用允许为空
     */
    public $Version;

    /**
     * @var string 模型卡型；历史数据和非页面调用允许为空
     */
    public $GPUType;

    /**
     * @var string 模型信息来源；空字符串兼容历史调用；MANAGED 仅支持效果评测和性能评测
     */
    public $ModelSource;

    /**
     * @var string 配置管理中的模型 ID；MANAGED 时与 SupplierId 同时必填
     */
    public $EvaluationModelInfoId;

    /**
     * @var string 配置管理中的供应商 ID；MANAGED 时与 EvaluationModelInfoId 同时必填 MANAGED 模式下，后端使用配置覆盖 Name、Version、GPUType、SupplierName 和 ThirdPartyAPIInfo
     */
    public $SupplierId;

    /**
     * @param SimpleCFSConfig $ModelCFSConfig <p>模型通过CFS路径指定</p>
     * @param PublicAlgo $PublicAlgo <p>内置大模型</p>
     * @param string $InferParam <p>推理超参</p>
     * @param string $ModelServiceCommand <p>推理服务启动参数</p>
     * @param array $ModelServiceEnvs <p>推理服务环境变量</p>
     * @param array $EvaluationFrameworkEnvs <p>评测脚本环境变量</p>
     * @param string $SystemPrompt <p>评测 system prompt</p>
     * @param string $Name <p>模型名称（如果有）</p>
     * @param ModelServiceAPIInfo $ModelServiceAPIInfo <p>模型服务调用信息</p>
     * @param ThirdPartyAPIInfo $ThirdPartyAPIInfo <p>第三方API调用信息</p>
     * @param PublicDataSourceFS $PublicDataSource <p>数据源</p>
     * @param GooseFSx $GooseFSx <p>GooseFSx文件系统配置</p>
     * @param CosPathInfo $CosPathInfo <p>COS物料</p>
     * @param InferredResultsAsModel $InferredResultsAsModel <p>评测集中推理结果作为模型的输出</p>
     * @param array $MetricsReuseSpecs <p>指标复用的配置</p>
     * @param ImageInfo $ModelServiceImageInfo <p>推理服务的镜像</p>
     * @param GooseFS $GooseFSSource <p>GooseFS配置</p>
     * @param array $BaselineIdList 本模型在本次评测中关联的基线标准 ID；填写时校验基线是否存在
     * @param string $SupplierName 供应商名称；MANAGED 模式可不传，由后端从配置覆盖
     * @param string $GooseFSxClientClusterId GooseFSx 客户端集群 ID；PublicDataSource 底层为 GooseFSx 时填写，与训练保持一致
     * @param string $Version 模型版本；历史数据和非页面调用允许为空
     * @param string $GPUType 模型卡型；历史数据和非页面调用允许为空
     * @param string $ModelSource 模型信息来源；空字符串兼容历史调用；MANAGED 仅支持效果评测和性能评测
     * @param string $EvaluationModelInfoId 配置管理中的模型 ID；MANAGED 时与 SupplierId 同时必填
     * @param string $SupplierId 配置管理中的供应商 ID；MANAGED 时与 EvaluationModelInfoId 同时必填 MANAGED 模式下，后端使用配置覆盖 Name、Version、GPUType、SupplierName 和 ThirdPartyAPIInfo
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
        if (array_key_exists("ModelCFSConfig",$param) and $param["ModelCFSConfig"] !== null) {
            $this->ModelCFSConfig = new SimpleCFSConfig();
            $this->ModelCFSConfig->deserialize($param["ModelCFSConfig"]);
        }

        if (array_key_exists("PublicAlgo",$param) and $param["PublicAlgo"] !== null) {
            $this->PublicAlgo = new PublicAlgo();
            $this->PublicAlgo->deserialize($param["PublicAlgo"]);
        }

        if (array_key_exists("InferParam",$param) and $param["InferParam"] !== null) {
            $this->InferParam = $param["InferParam"];
        }

        if (array_key_exists("ModelServiceCommand",$param) and $param["ModelServiceCommand"] !== null) {
            $this->ModelServiceCommand = $param["ModelServiceCommand"];
        }

        if (array_key_exists("ModelServiceEnvs",$param) and $param["ModelServiceEnvs"] !== null) {
            $this->ModelServiceEnvs = [];
            foreach ($param["ModelServiceEnvs"] as $key => $value){
                $obj = new EvaluationModelServiceEnv();
                $obj->deserialize($value);
                array_push($this->ModelServiceEnvs, $obj);
            }
        }

        if (array_key_exists("EvaluationFrameworkEnvs",$param) and $param["EvaluationFrameworkEnvs"] !== null) {
            $this->EvaluationFrameworkEnvs = [];
            foreach ($param["EvaluationFrameworkEnvs"] as $key => $value){
                $obj = new EvaluationFrameworkEnv();
                $obj->deserialize($value);
                array_push($this->EvaluationFrameworkEnvs, $obj);
            }
        }

        if (array_key_exists("SystemPrompt",$param) and $param["SystemPrompt"] !== null) {
            $this->SystemPrompt = $param["SystemPrompt"];
        }

        if (array_key_exists("Name",$param) and $param["Name"] !== null) {
            $this->Name = $param["Name"];
        }

        if (array_key_exists("ModelServiceAPIInfo",$param) and $param["ModelServiceAPIInfo"] !== null) {
            $this->ModelServiceAPIInfo = new ModelServiceAPIInfo();
            $this->ModelServiceAPIInfo->deserialize($param["ModelServiceAPIInfo"]);
        }

        if (array_key_exists("ThirdPartyAPIInfo",$param) and $param["ThirdPartyAPIInfo"] !== null) {
            $this->ThirdPartyAPIInfo = new ThirdPartyAPIInfo();
            $this->ThirdPartyAPIInfo->deserialize($param["ThirdPartyAPIInfo"]);
        }

        if (array_key_exists("PublicDataSource",$param) and $param["PublicDataSource"] !== null) {
            $this->PublicDataSource = new PublicDataSourceFS();
            $this->PublicDataSource->deserialize($param["PublicDataSource"]);
        }

        if (array_key_exists("GooseFSx",$param) and $param["GooseFSx"] !== null) {
            $this->GooseFSx = new GooseFSx();
            $this->GooseFSx->deserialize($param["GooseFSx"]);
        }

        if (array_key_exists("CosPathInfo",$param) and $param["CosPathInfo"] !== null) {
            $this->CosPathInfo = new CosPathInfo();
            $this->CosPathInfo->deserialize($param["CosPathInfo"]);
        }

        if (array_key_exists("InferredResultsAsModel",$param) and $param["InferredResultsAsModel"] !== null) {
            $this->InferredResultsAsModel = new InferredResultsAsModel();
            $this->InferredResultsAsModel->deserialize($param["InferredResultsAsModel"]);
        }

        if (array_key_exists("MetricsReuseSpecs",$param) and $param["MetricsReuseSpecs"] !== null) {
            $this->MetricsReuseSpecs = [];
            foreach ($param["MetricsReuseSpecs"] as $key => $value){
                $obj = new MetricsReuseSpec();
                $obj->deserialize($value);
                array_push($this->MetricsReuseSpecs, $obj);
            }
        }

        if (array_key_exists("ModelServiceImageInfo",$param) and $param["ModelServiceImageInfo"] !== null) {
            $this->ModelServiceImageInfo = new ImageInfo();
            $this->ModelServiceImageInfo->deserialize($param["ModelServiceImageInfo"]);
        }

        if (array_key_exists("GooseFSSource",$param) and $param["GooseFSSource"] !== null) {
            $this->GooseFSSource = new GooseFS();
            $this->GooseFSSource->deserialize($param["GooseFSSource"]);
        }

        if (array_key_exists("BaselineIdList",$param) and $param["BaselineIdList"] !== null) {
            $this->BaselineIdList = $param["BaselineIdList"];
        }

        if (array_key_exists("SupplierName",$param) and $param["SupplierName"] !== null) {
            $this->SupplierName = $param["SupplierName"];
        }

        if (array_key_exists("GooseFSxClientClusterId",$param) and $param["GooseFSxClientClusterId"] !== null) {
            $this->GooseFSxClientClusterId = $param["GooseFSxClientClusterId"];
        }

        if (array_key_exists("Version",$param) and $param["Version"] !== null) {
            $this->Version = $param["Version"];
        }

        if (array_key_exists("GPUType",$param) and $param["GPUType"] !== null) {
            $this->GPUType = $param["GPUType"];
        }

        if (array_key_exists("ModelSource",$param) and $param["ModelSource"] !== null) {
            $this->ModelSource = $param["ModelSource"];
        }

        if (array_key_exists("EvaluationModelInfoId",$param) and $param["EvaluationModelInfoId"] !== null) {
            $this->EvaluationModelInfoId = $param["EvaluationModelInfoId"];
        }

        if (array_key_exists("SupplierId",$param) and $param["SupplierId"] !== null) {
            $this->SupplierId = $param["SupplierId"];
        }
    }
}
