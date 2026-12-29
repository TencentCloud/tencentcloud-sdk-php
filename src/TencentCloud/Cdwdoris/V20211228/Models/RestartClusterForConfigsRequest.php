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
 * RestartClusterForConfigs请求参数结构体
 *
 * @method string getInstanceId() 获取<p>集群ID，例如cdwch-xxxx</p>
 * @method void setInstanceId(string $InstanceId) 设置<p>集群ID，例如cdwch-xxxx</p>
 * @method string getConfigName() 获取<p>配置文件名称</p>
 * @method void setConfigName(string $ConfigName) 设置<p>配置文件名称</p>
 * @method string getOperationType() 获取<p>grace_restart为优雅滚动重启 不填默认立刻重启</p>
 * @method void setOperationType(string $OperationType) 设置<p>grace_restart为优雅滚动重启 不填默认立刻重启</p>
 * @method integer getGracefulWaitingTime() 获取<p>滚动重启摘流等待时间，支持60、120、180秒，默认60秒</p>
 * @method void setGracefulWaitingTime(integer $GracefulWaitingTime) 设置<p>滚动重启摘流等待时间，支持60、120、180秒，默认60秒</p>
 */
class RestartClusterForConfigsRequest extends AbstractModel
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
     * @var string <p>grace_restart为优雅滚动重启 不填默认立刻重启</p>
     */
    public $OperationType;

    /**
     * @var integer <p>滚动重启摘流等待时间，支持60、120、180秒，默认60秒</p>
     */
    public $GracefulWaitingTime;

    /**
     * @param string $InstanceId <p>集群ID，例如cdwch-xxxx</p>
     * @param string $ConfigName <p>配置文件名称</p>
     * @param string $OperationType <p>grace_restart为优雅滚动重启 不填默认立刻重启</p>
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

        if (array_key_exists("OperationType",$param) and $param["OperationType"] !== null) {
            $this->OperationType = $param["OperationType"];
        }

        if (array_key_exists("GracefulWaitingTime",$param) and $param["GracefulWaitingTime"] !== null) {
            $this->GracefulWaitingTime = $param["GracefulWaitingTime"];
        }
    }
}
