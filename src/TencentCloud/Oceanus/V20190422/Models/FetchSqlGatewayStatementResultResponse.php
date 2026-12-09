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
 * FetchSqlGatewayStatementResult返回参数结构体
 *
 * @method array getErrorMessage() 获取<p>错误信息</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setErrorMessage(array $ErrorMessage) 设置<p>错误信息</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getResultType() 获取<p>返回类型</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setResultType(string $ResultType) 设置<p>返回类型</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method boolean getIsQueryResult() 获取<p>是否DQL结果</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setIsQueryResult(boolean $IsQueryResult) 设置<p>是否DQL结果</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getResultKind() 获取<p>结果类型</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setResultKind(string $ResultKind) 设置<p>结果类型</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method StatementResult getResults() 获取<p>结果</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setResults(StatementResult $Results) 设置<p>结果</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getNextResultUri() 获取<p>下一次请求的uri</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setNextResultUri(string $NextResultUri) 设置<p>下一次请求的uri</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getJobID() 获取<p>jobId</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setJobID(string $JobID) 设置<p>jobId</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getRequestId() 获取唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 * @method void setRequestId(string $RequestId) 设置唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 */
class FetchSqlGatewayStatementResultResponse extends AbstractModel
{
    /**
     * @var array <p>错误信息</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $ErrorMessage;

    /**
     * @var string <p>返回类型</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $ResultType;

    /**
     * @var boolean <p>是否DQL结果</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $IsQueryResult;

    /**
     * @var string <p>结果类型</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $ResultKind;

    /**
     * @var StatementResult <p>结果</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Results;

    /**
     * @var string <p>下一次请求的uri</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $NextResultUri;

    /**
     * @var string <p>jobId</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $JobID;

    /**
     * @var string 唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
     */
    public $RequestId;

    /**
     * @param array $ErrorMessage <p>错误信息</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $ResultType <p>返回类型</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param boolean $IsQueryResult <p>是否DQL结果</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $ResultKind <p>结果类型</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param StatementResult $Results <p>结果</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $NextResultUri <p>下一次请求的uri</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $JobID <p>jobId</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $RequestId 唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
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
        if (array_key_exists("ErrorMessage",$param) and $param["ErrorMessage"] !== null) {
            $this->ErrorMessage = $param["ErrorMessage"];
        }

        if (array_key_exists("ResultType",$param) and $param["ResultType"] !== null) {
            $this->ResultType = $param["ResultType"];
        }

        if (array_key_exists("IsQueryResult",$param) and $param["IsQueryResult"] !== null) {
            $this->IsQueryResult = $param["IsQueryResult"];
        }

        if (array_key_exists("ResultKind",$param) and $param["ResultKind"] !== null) {
            $this->ResultKind = $param["ResultKind"];
        }

        if (array_key_exists("Results",$param) and $param["Results"] !== null) {
            $this->Results = new StatementResult();
            $this->Results->deserialize($param["Results"]);
        }

        if (array_key_exists("NextResultUri",$param) and $param["NextResultUri"] !== null) {
            $this->NextResultUri = $param["NextResultUri"];
        }

        if (array_key_exists("JobID",$param) and $param["JobID"] !== null) {
            $this->JobID = $param["JobID"];
        }

        if (array_key_exists("RequestId",$param) and $param["RequestId"] !== null) {
            $this->RequestId = $param["RequestId"];
        }
    }
}
