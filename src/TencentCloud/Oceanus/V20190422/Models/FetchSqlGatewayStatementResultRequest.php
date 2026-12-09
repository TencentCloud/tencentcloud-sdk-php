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
namespace TencentCloud\Oceanus\V20190422\Models;
use TencentCloud\Common\AbstractModel;

/**
 * FetchSqlGatewayStatementResult请求参数结构体
 *
 * @method string getClusterId() 获取<p>集群ID</p>
 * @method void setClusterId(string $ClusterId) 设置<p>集群ID</p>
 * @method string getSessionId() 获取<p>Sql Gateway会话ID</p>
 * @method void setSessionId(string $SessionId) 设置<p>Sql Gateway会话ID</p>
 * @method string getOperationHandleId() 获取<p>sql的查询id</p>
 * @method void setOperationHandleId(string $OperationHandleId) 设置<p>sql的查询id</p>
 * @method string getResultUri() 获取<p>下一条结果的获取url，首次获取执行结果时可以为空，当获取下一批查询结果时需要传递</p>
 * @method void setResultUri(string $ResultUri) 设置<p>下一条结果的获取url，首次获取执行结果时可以为空，当获取下一批查询结果时需要传递</p>
 * @method string getFlinkVersion() 获取<p>flink version</p>
 * @method void setFlinkVersion(string $FlinkVersion) 设置<p>flink version</p>
 */
class FetchSqlGatewayStatementResultRequest extends AbstractModel
{
    /**
     * @var string <p>集群ID</p>
     */
    public $ClusterId;

    /**
     * @var string <p>Sql Gateway会话ID</p>
     */
    public $SessionId;

    /**
     * @var string <p>sql的查询id</p>
     */
    public $OperationHandleId;

    /**
     * @var string <p>下一条结果的获取url，首次获取执行结果时可以为空，当获取下一批查询结果时需要传递</p>
     */
    public $ResultUri;

    /**
     * @var string <p>flink version</p>
     */
    public $FlinkVersion;

    /**
     * @param string $ClusterId <p>集群ID</p>
     * @param string $SessionId <p>Sql Gateway会话ID</p>
     * @param string $OperationHandleId <p>sql的查询id</p>
     * @param string $ResultUri <p>下一条结果的获取url，首次获取执行结果时可以为空，当获取下一批查询结果时需要传递</p>
     * @param string $FlinkVersion <p>flink version</p>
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
        if (array_key_exists("ClusterId",$param) and $param["ClusterId"] !== null) {
            $this->ClusterId = $param["ClusterId"];
        }

        if (array_key_exists("SessionId",$param) and $param["SessionId"] !== null) {
            $this->SessionId = $param["SessionId"];
        }

        if (array_key_exists("OperationHandleId",$param) and $param["OperationHandleId"] !== null) {
            $this->OperationHandleId = $param["OperationHandleId"];
        }

        if (array_key_exists("ResultUri",$param) and $param["ResultUri"] !== null) {
            $this->ResultUri = $param["ResultUri"];
        }

        if (array_key_exists("FlinkVersion",$param) and $param["FlinkVersion"] !== null) {
            $this->FlinkVersion = $param["FlinkVersion"];
        }
    }
}
