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
 * TerminateClusterNodes请求参数结构体
 *
 * @method string getInstanceId() 获取<p>实例ID</p>
 * @method void setInstanceId(string $InstanceId) 设置<p>实例ID</p>
 * @method array getCvmInstanceIds() 获取<p>销毁资源列表</p>
 * @method void setCvmInstanceIds(array $CvmInstanceIds) 设置<p>销毁资源列表</p>
 * @method string getNodeFlag() 获取<p>销毁节点类型取值范围：<br>  <li>MASTER</li><br>  <li>TASK</li><br>  <li>CORE</li><br>  <li>ROUTER</li></p>
 * @method void setNodeFlag(string $NodeFlag) 设置<p>销毁节点类型取值范围：<br>  <li>MASTER</li><br>  <li>TASK</li><br>  <li>CORE</li><br>  <li>ROUTER</li></p>
 * @method boolean getGraceDownFlag() 获取<p>优雅缩容开关<br>  <li>true:开启</li><br>  <li>false:不开启</li></p>
 * @method void setGraceDownFlag(boolean $GraceDownFlag) 设置<p>优雅缩容开关<br>  <li>true:开启</li><br>  <li>false:不开启</li></p>
 * @method integer getGraceDownTime() 获取<p>优雅缩容等待时间,时间范围60到1800  单位秒</p>
 * @method void setGraceDownTime(integer $GraceDownTime) 设置<p>优雅缩容等待时间,时间范围60到1800  单位秒</p>
 * @method PreScaleInScriptConfig getPreScaleInScriptConfig() 获取<p>节点缩容前脚本</p>
 * @method void setPreScaleInScriptConfig(PreScaleInScriptConfig $PreScaleInScriptConfig) 设置<p>节点缩容前脚本</p>
 */
class TerminateClusterNodesRequest extends AbstractModel
{
    /**
     * @var string <p>实例ID</p>
     */
    public $InstanceId;

    /**
     * @var array <p>销毁资源列表</p>
     */
    public $CvmInstanceIds;

    /**
     * @var string <p>销毁节点类型取值范围：<br>  <li>MASTER</li><br>  <li>TASK</li><br>  <li>CORE</li><br>  <li>ROUTER</li></p>
     */
    public $NodeFlag;

    /**
     * @var boolean <p>优雅缩容开关<br>  <li>true:开启</li><br>  <li>false:不开启</li></p>
     */
    public $GraceDownFlag;

    /**
     * @var integer <p>优雅缩容等待时间,时间范围60到1800  单位秒</p>
     */
    public $GraceDownTime;

    /**
     * @var PreScaleInScriptConfig <p>节点缩容前脚本</p>
     */
    public $PreScaleInScriptConfig;

    /**
     * @param string $InstanceId <p>实例ID</p>
     * @param array $CvmInstanceIds <p>销毁资源列表</p>
     * @param string $NodeFlag <p>销毁节点类型取值范围：<br>  <li>MASTER</li><br>  <li>TASK</li><br>  <li>CORE</li><br>  <li>ROUTER</li></p>
     * @param boolean $GraceDownFlag <p>优雅缩容开关<br>  <li>true:开启</li><br>  <li>false:不开启</li></p>
     * @param integer $GraceDownTime <p>优雅缩容等待时间,时间范围60到1800  单位秒</p>
     * @param PreScaleInScriptConfig $PreScaleInScriptConfig <p>节点缩容前脚本</p>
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
        if (array_key_exists("InstanceId",$param) and $param["InstanceId"] !== null) {
            $this->InstanceId = $param["InstanceId"];
        }

        if (array_key_exists("CvmInstanceIds",$param) and $param["CvmInstanceIds"] !== null) {
            $this->CvmInstanceIds = $param["CvmInstanceIds"];
        }

        if (array_key_exists("NodeFlag",$param) and $param["NodeFlag"] !== null) {
            $this->NodeFlag = $param["NodeFlag"];
        }

        if (array_key_exists("GraceDownFlag",$param) and $param["GraceDownFlag"] !== null) {
            $this->GraceDownFlag = $param["GraceDownFlag"];
        }

        if (array_key_exists("GraceDownTime",$param) and $param["GraceDownTime"] !== null) {
            $this->GraceDownTime = $param["GraceDownTime"];
        }

        if (array_key_exists("PreScaleInScriptConfig",$param) and $param["PreScaleInScriptConfig"] !== null) {
            $this->PreScaleInScriptConfig = new PreScaleInScriptConfig();
            $this->PreScaleInScriptConfig->deserialize($param["PreScaleInScriptConfig"]);
        }
    }
}
