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
namespace TencentCloud\Cdwdoris\V20211228\Models;
use TencentCloud\Common\AbstractModel;

/**
 * RestartClusterForNode请求参数结构体
 *
 * @method string getInstanceId() 获取<p>集群ID，例如cdwch-xxxx</p>
 * @method void setInstanceId(string $InstanceId) 设置<p>集群ID，例如cdwch-xxxx</p>
 * @method string getConfigName() 获取<p>配置文件名称</p>
 * @method void setConfigName(string $ConfigName) 设置<p>配置文件名称</p>
 * @method integer getBatchSize() 获取<p>每次重启的批次</p>
 * @method void setBatchSize(integer $BatchSize) 设置<p>每次重启的批次</p>
 * @method array getNodeList() 获取<p>重启节点</p>
 * @method void setNodeList(array $NodeList) 设置<p>重启节点</p>
 * @method boolean getRollingRestart() 获取<p>false表示非滚动重启，true表示滚动重启</p>
 * @method void setRollingRestart(boolean $RollingRestart) 设置<p>false表示非滚动重启，true表示滚动重启</p>
 * @method integer getGracefulWaitingTime() 获取<p>滚动重启摘流等待时间，支持60、120、180秒，默认60秒</p>
 * @method void setGracefulWaitingTime(integer $GracefulWaitingTime) 设置<p>滚动重启摘流等待时间，支持60、120、180秒，默认60秒</p>
 */
class RestartClusterForNodeRequest extends AbstractModel
{
    /**
     * @var string <p>集群ID，例如cdwch-xxxx</p>
     */
    public $InstanceId;

    /**
     * @var string <p>配置文件名称</p>
     */
    public $ConfigName;

    /**
     * @var integer <p>每次重启的批次</p>
     */
    public $BatchSize;

    /**
     * @var array <p>重启节点</p>
     */
    public $NodeList;

    /**
     * @var boolean <p>false表示非滚动重启，true表示滚动重启</p>
     */
    public $RollingRestart;

    /**
     * @var integer <p>滚动重启摘流等待时间，支持60、120、180秒，默认60秒</p>
     */
    public $GracefulWaitingTime;

    /**
     * @param string $InstanceId <p>集群ID，例如cdwch-xxxx</p>
     * @param string $ConfigName <p>配置文件名称</p>
     * @param integer $BatchSize <p>每次重启的批次</p>
     * @param array $NodeList <p>重启节点</p>
     * @param boolean $RollingRestart <p>false表示非滚动重启，true表示滚动重启</p>
     * @param integer $GracefulWaitingTime <p>滚动重启摘流等待时间，支持60、120、180秒，默认60秒</p>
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

        if (array_key_exists("ConfigName",$param) and $param["ConfigName"] !== null) {
            $this->ConfigName = $param["ConfigName"];
        }

        if (array_key_exists("BatchSize",$param) and $param["BatchSize"] !== null) {
            $this->BatchSize = $param["BatchSize"];
        }

        if (array_key_exists("NodeList",$param) and $param["NodeList"] !== null) {
            $this->NodeList = $param["NodeList"];
        }

        if (array_key_exists("RollingRestart",$param) and $param["RollingRestart"] !== null) {
            $this->RollingRestart = $param["RollingRestart"];
        }

        if (array_key_exists("GracefulWaitingTime",$param) and $param["GracefulWaitingTime"] !== null) {
            $this->GracefulWaitingTime = $param["GracefulWaitingTime"];
        }
    }
}
