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
namespace TencentCloud\Es\V20180416\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 数据接入tke数据源
 *
 * @method string getVpcId() 获取<p>数据源所属vpc id，创建后不允许修改</p>
 * @method void setVpcId(string $VpcId) 设置<p>数据源所属vpc id，创建后不允许修改</p>
 * @method string getTkeId() 获取<p>tke实例id，创建后不允许修改</p>
 * @method void setTkeId(string $TkeId) 设置<p>tke实例id，创建后不允许修改</p>
 * @method array getIncludeNamespaces() 获取<p>tke包含的命名空间</p>
 * @method void setIncludeNamespaces(array $IncludeNamespaces) 设置<p>tke包含的命名空间</p>
 * @method array getExcludeNamespaces() 获取<p>tke不包含的命名空间</p>
 * @method void setExcludeNamespaces(array $ExcludeNamespaces) 设置<p>tke不包含的命名空间</p>
 * @method string getContainerName() 获取<p>tke容器名称</p>
 * @method void setContainerName(string $ContainerName) 设置<p>tke容器名称</p>
 * @method string getLogFilters() 获取<p>tke日志内容过滤</p>
 * @method void setLogFilters(string $LogFilters) 设置<p>tke日志内容过滤</p>
 * @method string getConfigContent() 获取<p>tke beats配置项</p>
 * @method void setConfigContent(string $ConfigContent) 设置<p>tke beats配置项</p>
 * @method array getPodLabel() 获取<p>tke pod标签</p>
 * @method void setPodLabel(array $PodLabel) 设置<p>tke pod标签</p>
 * @method string getInputType() 获取<p>/</p>
 * @method void setInputType(string $InputType) 设置<p>/</p>
 * @method string getInputPath() 获取<p>tke 日志采集路径</p>
 * @method void setInputPath(string $InputPath) 设置<p>tke 日志采集路径</p>
 */
class DiSourceTke extends AbstractModel
{
    /**
     * @var string <p>数据源所属vpc id，创建后不允许修改</p>
     */
    public $VpcId;

    /**
     * @var string <p>tke实例id，创建后不允许修改</p>
     */
    public $TkeId;

    /**
     * @var array <p>tke包含的命名空间</p>
     */
    public $IncludeNamespaces;

    /**
     * @var array <p>tke不包含的命名空间</p>
     */
    public $ExcludeNamespaces;

    /**
     * @var string <p>tke容器名称</p>
     */
    public $ContainerName;

    /**
     * @var string <p>tke日志内容过滤</p>
     */
    public $LogFilters;

    /**
     * @var string <p>tke beats配置项</p>
     */
    public $ConfigContent;

    /**
     * @var array <p>tke pod标签</p>
     */
    public $PodLabel;

    /**
     * @var string <p>/</p>
     */
    public $InputType;

    /**
     * @var string <p>tke 日志采集路径</p>
     */
    public $InputPath;

    /**
     * @param string $VpcId <p>数据源所属vpc id，创建后不允许修改</p>
     * @param string $TkeId <p>tke实例id，创建后不允许修改</p>
     * @param array $IncludeNamespaces <p>tke包含的命名空间</p>
     * @param array $ExcludeNamespaces <p>tke不包含的命名空间</p>
     * @param string $ContainerName <p>tke容器名称</p>
     * @param string $LogFilters <p>tke日志内容过滤</p>
     * @param string $ConfigContent <p>tke beats配置项</p>
     * @param array $PodLabel <p>tke pod标签</p>
     * @param string $InputType <p>/</p>
     * @param string $InputPath <p>tke 日志采集路径</p>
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
        if (array_key_exists("VpcId",$param) and $param["VpcId"] !== null) {
            $this->VpcId = $param["VpcId"];
        }

        if (array_key_exists("TkeId",$param) and $param["TkeId"] !== null) {
            $this->TkeId = $param["TkeId"];
        }

        if (array_key_exists("IncludeNamespaces",$param) and $param["IncludeNamespaces"] !== null) {
            $this->IncludeNamespaces = $param["IncludeNamespaces"];
        }

        if (array_key_exists("ExcludeNamespaces",$param) and $param["ExcludeNamespaces"] !== null) {
            $this->ExcludeNamespaces = $param["ExcludeNamespaces"];
        }

        if (array_key_exists("ContainerName",$param) and $param["ContainerName"] !== null) {
            $this->ContainerName = $param["ContainerName"];
        }

        if (array_key_exists("LogFilters",$param) and $param["LogFilters"] !== null) {
            $this->LogFilters = $param["LogFilters"];
        }

        if (array_key_exists("ConfigContent",$param) and $param["ConfigContent"] !== null) {
            $this->ConfigContent = $param["ConfigContent"];
        }

        if (array_key_exists("PodLabel",$param) and $param["PodLabel"] !== null) {
            $this->PodLabel = [];
            foreach ($param["PodLabel"] as $key => $value){
                $obj = new DiSourceTkePodLabel();
                $obj->deserialize($value);
                array_push($this->PodLabel, $obj);
            }
        }

        if (array_key_exists("InputType",$param) and $param["InputType"] !== null) {
            $this->InputType = $param["InputType"];
        }

        if (array_key_exists("InputPath",$param) and $param["InputPath"] !== null) {
            $this->InputPath = $param["InputPath"];
        }
    }
}
