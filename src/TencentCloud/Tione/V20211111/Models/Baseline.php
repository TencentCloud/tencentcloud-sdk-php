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
 * 评测基线标准
 *
 * @method string getBaselineId() 获取基线标准ID，编辑时需要填写
 * @method void setBaselineId(string $BaselineId) 设置基线标准ID，编辑时需要填写
 * @method string getSource() 获取类别/来源：SUPPLIER(供应商)、OTHERS(其他)
 * @method void setSource(string $Source) 设置类别/来源：SUPPLIER(供应商)、OTHERS(其他)
 * @method string getName() 获取基线标准名称，不超过60个字符，仅支持中英文、数字、下划线、短横、英文句号和空格，只能以中英文、数字开头
 * @method void setName(string $Name) 设置基线标准名称，不超过60个字符，仅支持中英文、数字、下划线、短横、英文句号和空格，只能以中英文、数字开头
 * @method string getCategory() 获取类型：CAPABILITY(功能)、EFFICIENCY(性能)、QUALITY(效果)
 * @method void setCategory(string $Category) 设置类型：CAPABILITY(功能)、EFFICIENCY(性能)、QUALITY(效果)
 * @method UserBriefInfo getCreator() 获取创建者信息
 * @method void setCreator(UserBriefInfo $Creator) 设置创建者信息
 * @method array getAdministratorList() 获取负责人列表
 * @method void setAdministratorList(array $AdministratorList) 设置负责人列表
 * @method string getDescription() 获取备注，最大长度512
 * @method void setDescription(string $Description) 设置备注，最大长度512
 * @method string getUpdateTime() 获取更新时间
 * @method void setUpdateTime(string $UpdateTime) 设置更新时间
 * @method string getModelName() 获取模型名称，不超过60个字符，仅支持中英文、数字、下划线、短横、英文句号和空格，只能以中英文、数字开头
 * @method void setModelName(string $ModelName) 设置模型名称，不超过60个字符，仅支持中英文、数字、下划线、短横、英文句号和空格，只能以中英文、数字开头
 * @method string getSupplierName() 获取供应商名称，当Source为SUPPLIER时不为空，不超过60个字符，仅支持中英文、数字、下划线、短横、英文句号和空格，只能以中英文、数字开头
 * @method void setSupplierName(string $SupplierName) 设置供应商名称，当Source为SUPPLIER时不为空，不超过60个字符，仅支持中英文、数字、下划线、短横、英文句号和空格，只能以中英文、数字开头
 * @method string getTaskId() 获取评测任务ID
 * @method void setTaskId(string $TaskId) 设置评测任务ID
 * @method array getEvaluationSetBaselineList() 获取评测集基线指标的列表
 * @method void setEvaluationSetBaselineList(array $EvaluationSetBaselineList) 设置评测集基线指标的列表
 * @method string getCreateTime() 获取创建时间
 * @method void setCreateTime(string $CreateTime) 设置创建时间
 * @method string getVersion() 获取模型版本；历史数据允许为空
 * @method void setVersion(string $Version) 设置模型版本；历史数据允许为空
 * @method string getGPUType() 获取模型卡型；历史数据允许为空
 * @method void setGPUType(string $GPUType) 设置模型卡型；历史数据允许为空
 * @method string getEvaluationModelInfoId() 获取配置管理中的模型 ID；与 SupplierId 同时非空表示 MANAGED，手工录入或历史数据允许为空
 * @method void setEvaluationModelInfoId(string $EvaluationModelInfoId) 设置配置管理中的模型 ID；与 SupplierId 同时非空表示 MANAGED，手工录入或历史数据允许为空
 * @method string getSupplierId() 获取配置管理中的供应商 ID；与 EvaluationModelInfoId 同时非空表示 MANAGED MANAGED 时后端使用配置覆盖 SupplierName、ModelName、Version 和 GPUType
 * @method void setSupplierId(string $SupplierId) 设置配置管理中的供应商 ID；与 EvaluationModelInfoId 同时非空表示 MANAGED MANAGED 时后端使用配置覆盖 SupplierName、ModelName、Version 和 GPUType
 */
class Baseline extends AbstractModel
{
    /**
     * @var string 基线标准ID，编辑时需要填写
     */
    public $BaselineId;

    /**
     * @var string 类别/来源：SUPPLIER(供应商)、OTHERS(其他)
     */
    public $Source;

    /**
     * @var string 基线标准名称，不超过60个字符，仅支持中英文、数字、下划线、短横、英文句号和空格，只能以中英文、数字开头
     */
    public $Name;

    /**
     * @var string 类型：CAPABILITY(功能)、EFFICIENCY(性能)、QUALITY(效果)
     */
    public $Category;

    /**
     * @var UserBriefInfo 创建者信息
     */
    public $Creator;

    /**
     * @var array 负责人列表
     */
    public $AdministratorList;

    /**
     * @var string 备注，最大长度512
     */
    public $Description;

    /**
     * @var string 更新时间
     */
    public $UpdateTime;

    /**
     * @var string 模型名称，不超过60个字符，仅支持中英文、数字、下划线、短横、英文句号和空格，只能以中英文、数字开头
     */
    public $ModelName;

    /**
     * @var string 供应商名称，当Source为SUPPLIER时不为空，不超过60个字符，仅支持中英文、数字、下划线、短横、英文句号和空格，只能以中英文、数字开头
     */
    public $SupplierName;

    /**
     * @var string 评测任务ID
     */
    public $TaskId;

    /**
     * @var array 评测集基线指标的列表
     */
    public $EvaluationSetBaselineList;

    /**
     * @var string 创建时间
     */
    public $CreateTime;

    /**
     * @var string 模型版本；历史数据允许为空
     */
    public $Version;

    /**
     * @var string 模型卡型；历史数据允许为空
     */
    public $GPUType;

    /**
     * @var string 配置管理中的模型 ID；与 SupplierId 同时非空表示 MANAGED，手工录入或历史数据允许为空
     */
    public $EvaluationModelInfoId;

    /**
     * @var string 配置管理中的供应商 ID；与 EvaluationModelInfoId 同时非空表示 MANAGED MANAGED 时后端使用配置覆盖 SupplierName、ModelName、Version 和 GPUType
     */
    public $SupplierId;

    /**
     * @param string $BaselineId 基线标准ID，编辑时需要填写
     * @param string $Source 类别/来源：SUPPLIER(供应商)、OTHERS(其他)
     * @param string $Name 基线标准名称，不超过60个字符，仅支持中英文、数字、下划线、短横、英文句号和空格，只能以中英文、数字开头
     * @param string $Category 类型：CAPABILITY(功能)、EFFICIENCY(性能)、QUALITY(效果)
     * @param UserBriefInfo $Creator 创建者信息
     * @param array $AdministratorList 负责人列表
     * @param string $Description 备注，最大长度512
     * @param string $UpdateTime 更新时间
     * @param string $ModelName 模型名称，不超过60个字符，仅支持中英文、数字、下划线、短横、英文句号和空格，只能以中英文、数字开头
     * @param string $SupplierName 供应商名称，当Source为SUPPLIER时不为空，不超过60个字符，仅支持中英文、数字、下划线、短横、英文句号和空格，只能以中英文、数字开头
     * @param string $TaskId 评测任务ID
     * @param array $EvaluationSetBaselineList 评测集基线指标的列表
     * @param string $CreateTime 创建时间
     * @param string $Version 模型版本；历史数据允许为空
     * @param string $GPUType 模型卡型；历史数据允许为空
     * @param string $EvaluationModelInfoId 配置管理中的模型 ID；与 SupplierId 同时非空表示 MANAGED，手工录入或历史数据允许为空
     * @param string $SupplierId 配置管理中的供应商 ID；与 EvaluationModelInfoId 同时非空表示 MANAGED MANAGED 时后端使用配置覆盖 SupplierName、ModelName、Version 和 GPUType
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
        if (array_key_exists("BaselineId",$param) and $param["BaselineId"] !== null) {
            $this->BaselineId = $param["BaselineId"];
        }

        if (array_key_exists("Source",$param) and $param["Source"] !== null) {
            $this->Source = $param["Source"];
        }

        if (array_key_exists("Name",$param) and $param["Name"] !== null) {
            $this->Name = $param["Name"];
        }

        if (array_key_exists("Category",$param) and $param["Category"] !== null) {
            $this->Category = $param["Category"];
        }

        if (array_key_exists("Creator",$param) and $param["Creator"] !== null) {
            $this->Creator = new UserBriefInfo();
            $this->Creator->deserialize($param["Creator"]);
        }

        if (array_key_exists("AdministratorList",$param) and $param["AdministratorList"] !== null) {
            $this->AdministratorList = [];
            foreach ($param["AdministratorList"] as $key => $value){
                $obj = new UserBriefInfo();
                $obj->deserialize($value);
                array_push($this->AdministratorList, $obj);
            }
        }

        if (array_key_exists("Description",$param) and $param["Description"] !== null) {
            $this->Description = $param["Description"];
        }

        if (array_key_exists("UpdateTime",$param) and $param["UpdateTime"] !== null) {
            $this->UpdateTime = $param["UpdateTime"];
        }

        if (array_key_exists("ModelName",$param) and $param["ModelName"] !== null) {
            $this->ModelName = $param["ModelName"];
        }

        if (array_key_exists("SupplierName",$param) and $param["SupplierName"] !== null) {
            $this->SupplierName = $param["SupplierName"];
        }

        if (array_key_exists("TaskId",$param) and $param["TaskId"] !== null) {
            $this->TaskId = $param["TaskId"];
        }

        if (array_key_exists("EvaluationSetBaselineList",$param) and $param["EvaluationSetBaselineList"] !== null) {
            $this->EvaluationSetBaselineList = [];
            foreach ($param["EvaluationSetBaselineList"] as $key => $value){
                $obj = new EvaluationSetBaseline();
                $obj->deserialize($value);
                array_push($this->EvaluationSetBaselineList, $obj);
            }
        }

        if (array_key_exists("CreateTime",$param) and $param["CreateTime"] !== null) {
            $this->CreateTime = $param["CreateTime"];
        }

        if (array_key_exists("Version",$param) and $param["Version"] !== null) {
            $this->Version = $param["Version"];
        }

        if (array_key_exists("GPUType",$param) and $param["GPUType"] !== null) {
            $this->GPUType = $param["GPUType"];
        }

        if (array_key_exists("EvaluationModelInfoId",$param) and $param["EvaluationModelInfoId"] !== null) {
            $this->EvaluationModelInfoId = $param["EvaluationModelInfoId"];
        }

        if (array_key_exists("SupplierId",$param) and $param["SupplierId"] !== null) {
            $this->SupplierId = $param["SupplierId"];
        }
    }
}
