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
namespace TencentCloud\Emr\V20190103\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 预执行脚本配置
 *
 * @method string getPath() 获取<p>脚本在COS上路径</p>
 * @method void setPath(string $Path) 设置<p>脚本在COS上路径</p>
 * @method string getArgs() 获取<p>执行脚本参数</p>
 * @method void setArgs(string $Args) 设置<p>执行脚本参数</p>
 * @method string getBucket() 获取<p>COS的Bucket名称</p>
 * @method void setBucket(string $Bucket) 设置<p>COS的Bucket名称</p>
 * @method string getRegion() 获取<p>COS的Region名称</p>
 * @method void setRegion(string $Region) 设置<p>COS的Region名称</p>
 * @method string getDomain() 获取<p>COS的Domain数据</p>
 * @method void setDomain(string $Domain) 设置<p>COS的Domain数据</p>
 * @method integer getRunOrder() 获取<p>执行顺序</p>
 * @method void setRunOrder(integer $RunOrder) 设置<p>执行顺序</p>
 * @method string getWhenRun() 获取<p>resourceAfter（资源申请完成、主机初始化完成后）、clusterBefore（软件安装完成后、集群启动前）、clusterAfter（集群启动完成后）、serviceBefore（节点销毁（缩容）流程中）</p>
 * @method void setWhenRun(string $WhenRun) 设置<p>resourceAfter（资源申请完成、主机初始化完成后）、clusterBefore（软件安装完成后、集群启动前）、clusterAfter（集群启动完成后）、serviceBefore（节点销毁（缩容）流程中）</p>
 * @method string getCosFileName() 获取<p>脚本文件名</p>
 * @method void setCosFileName(string $CosFileName) 设置<p>脚本文件名</p>
 * @method string getCosFileURI() 获取<p>脚本的cos地址</p>
 * @method void setCosFileURI(string $CosFileURI) 设置<p>脚本的cos地址</p>
 * @method string getCosSecretId() 获取<p>cos的SecretId</p>
 * @method void setCosSecretId(string $CosSecretId) 设置<p>cos的SecretId</p>
 * @method string getCosSecretKey() 获取<p>Cos的SecretKey</p>
 * @method void setCosSecretKey(string $CosSecretKey) 设置<p>Cos的SecretKey</p>
 * @method string getAppId() 获取<p>cos的appid</p>
 * @method void setAppId(string $AppId) 设置<p>cos的appid</p>
 * @method string getRemark() 获取<p>备注</p>
 * @method void setRemark(string $Remark) 设置<p>备注</p>
 * @method array getNodeTypes() 获取<p>节点类型</p>
 * @method void setNodeTypes(array $NodeTypes) 设置<p>节点类型</p>
 * @method string getFailurePolicy() 获取<p>脚本执行规则</p>
 * @method void setFailurePolicy(string $FailurePolicy) 设置<p>脚本执行规则</p>
 */
class PreExecuteFileSetting extends AbstractModel
{
    /**
     * @var string <p>脚本在COS上路径</p>
     */
    public $Path;

    /**
     * @var string <p>执行脚本参数</p>
     */
    public $Args;

    /**
     * @var string <p>COS的Bucket名称</p>
     */
    public $Bucket;

    /**
     * @var string <p>COS的Region名称</p>
     */
    public $Region;

    /**
     * @var string <p>COS的Domain数据</p>
     */
    public $Domain;

    /**
     * @var integer <p>执行顺序</p>
     */
    public $RunOrder;

    /**
     * @var string <p>resourceAfter（资源申请完成、主机初始化完成后）、clusterBefore（软件安装完成后、集群启动前）、clusterAfter（集群启动完成后）、serviceBefore（节点销毁（缩容）流程中）</p>
     */
    public $WhenRun;

    /**
     * @var string <p>脚本文件名</p>
     */
    public $CosFileName;

    /**
     * @var string <p>脚本的cos地址</p>
     */
    public $CosFileURI;

    /**
     * @var string <p>cos的SecretId</p>
     */
    public $CosSecretId;

    /**
     * @var string <p>Cos的SecretKey</p>
     */
    public $CosSecretKey;

    /**
     * @var string <p>cos的appid</p>
     */
    public $AppId;

    /**
     * @var string <p>备注</p>
     */
    public $Remark;

    /**
     * @var array <p>节点类型</p>
     */
    public $NodeTypes;

    /**
     * @var string <p>脚本执行规则</p>
     */
    public $FailurePolicy;

    /**
     * @param string $Path <p>脚本在COS上路径</p>
     * @param string $Args <p>执行脚本参数</p>
     * @param string $Bucket <p>COS的Bucket名称</p>
     * @param string $Region <p>COS的Region名称</p>
     * @param string $Domain <p>COS的Domain数据</p>
     * @param integer $RunOrder <p>执行顺序</p>
     * @param string $WhenRun <p>resourceAfter（资源申请完成、主机初始化完成后）、clusterBefore（软件安装完成后、集群启动前）、clusterAfter（集群启动完成后）、serviceBefore（节点销毁（缩容）流程中）</p>
     * @param string $CosFileName <p>脚本文件名</p>
     * @param string $CosFileURI <p>脚本的cos地址</p>
     * @param string $CosSecretId <p>cos的SecretId</p>
     * @param string $CosSecretKey <p>Cos的SecretKey</p>
     * @param string $AppId <p>cos的appid</p>
     * @param string $Remark <p>备注</p>
     * @param array $NodeTypes <p>节点类型</p>
     * @param string $FailurePolicy <p>脚本执行规则</p>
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
        if (array_key_exists("Path",$param) and $param["Path"] !== null) {
            $this->Path = $param["Path"];
        }

        if (array_key_exists("Args",$param) and $param["Args"] !== null) {
            $this->Args = $param["Args"];
        }

        if (array_key_exists("Bucket",$param) and $param["Bucket"] !== null) {
            $this->Bucket = $param["Bucket"];
        }

        if (array_key_exists("Region",$param) and $param["Region"] !== null) {
            $this->Region = $param["Region"];
        }

        if (array_key_exists("Domain",$param) and $param["Domain"] !== null) {
            $this->Domain = $param["Domain"];
        }

        if (array_key_exists("RunOrder",$param) and $param["RunOrder"] !== null) {
            $this->RunOrder = $param["RunOrder"];
        }

        if (array_key_exists("WhenRun",$param) and $param["WhenRun"] !== null) {
            $this->WhenRun = $param["WhenRun"];
        }

        if (array_key_exists("CosFileName",$param) and $param["CosFileName"] !== null) {
            $this->CosFileName = $param["CosFileName"];
        }

        if (array_key_exists("CosFileURI",$param) and $param["CosFileURI"] !== null) {
            $this->CosFileURI = $param["CosFileURI"];
        }

        if (array_key_exists("CosSecretId",$param) and $param["CosSecretId"] !== null) {
            $this->CosSecretId = $param["CosSecretId"];
        }

        if (array_key_exists("CosSecretKey",$param) and $param["CosSecretKey"] !== null) {
            $this->CosSecretKey = $param["CosSecretKey"];
        }

        if (array_key_exists("AppId",$param) and $param["AppId"] !== null) {
            $this->AppId = $param["AppId"];
        }

        if (array_key_exists("Remark",$param) and $param["Remark"] !== null) {
            $this->Remark = $param["Remark"];
        }

        if (array_key_exists("NodeTypes",$param) and $param["NodeTypes"] !== null) {
            $this->NodeTypes = $param["NodeTypes"];
        }

        if (array_key_exists("FailurePolicy",$param) and $param["FailurePolicy"] !== null) {
            $this->FailurePolicy = $param["FailurePolicy"];
        }
    }
}
