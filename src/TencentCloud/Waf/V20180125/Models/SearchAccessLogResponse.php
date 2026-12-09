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
namespace TencentCloud\Waf\V20180125\Models;
use TencentCloud\Common\AbstractModel;

/**
 * SearchAccessLog返回参数结构体
 *
 * @method string getContext() 获取<p>新接口此字段失效，默认返回空字符串</p>
 * @method void setContext(string $Context) 设置<p>新接口此字段失效，默认返回空字符串</p>
 * @method boolean getListOver() 获取<p>日志查询结果是否全部返回，其中，“true”表示结果返回，“false”表示结果为返回</p>
 * @method void setListOver(boolean $ListOver) 设置<p>日志查询结果是否全部返回，其中，“true”表示结果返回，“false”表示结果为返回</p>
 * @method boolean getAnalysis() 获取<p>返回的是否为分析结果，其中，“true”表示返回分析结果，“false”表示未返回分析结果</p>
 * @method void setAnalysis(boolean $Analysis) 设置<p>返回的是否为分析结果，其中，“true”表示返回分析结果，“false”表示未返回分析结果</p>
 * @method array getColNames() 获取<p>如果Analysis为True，则返回分析结果的列名，否则为空<br>注意：此字段可能返回 null，表示取不到有效值。</p>
 * @method void setColNames(array $ColNames) 设置<p>如果Analysis为True，则返回分析结果的列名，否则为空<br>注意：此字段可能返回 null，表示取不到有效值。</p>
 * @method array getResults() 获取<p>日志查询结果；当Analysis为True时，可能返回为null<br>注意：此字段可能返回 null，表示取不到有效值</p>
 * @method void setResults(array $Results) 设置<p>日志查询结果；当Analysis为True时，可能返回为null<br>注意：此字段可能返回 null，表示取不到有效值</p>
 * @method array getAnalysisResults() 获取<p>日志分析结果；当Analysis为False时，可能返回为null<br>注意：此字段可能返回 null，表示取不到有效值</p>
 * @method void setAnalysisResults(array $AnalysisResults) 设置<p>日志分析结果；当Analysis为False时，可能返回为null<br>注意：此字段可能返回 null，表示取不到有效值</p>
 * @method string getRequestId() 获取唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 * @method void setRequestId(string $RequestId) 设置唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 */
class SearchAccessLogResponse extends AbstractModel
{
    /**
     * @var string <p>新接口此字段失效，默认返回空字符串</p>
     */
    public $Context;

    /**
     * @var boolean <p>日志查询结果是否全部返回，其中，“true”表示结果返回，“false”表示结果为返回</p>
     */
    public $ListOver;

    /**
     * @var boolean <p>返回的是否为分析结果，其中，“true”表示返回分析结果，“false”表示未返回分析结果</p>
     */
    public $Analysis;

    /**
     * @var array <p>如果Analysis为True，则返回分析结果的列名，否则为空<br>注意：此字段可能返回 null，表示取不到有效值。</p>
     * @deprecated
     */
    public $ColNames;

    /**
     * @var array <p>日志查询结果；当Analysis为True时，可能返回为null<br>注意：此字段可能返回 null，表示取不到有效值</p>
     */
    public $Results;

    /**
     * @var array <p>日志分析结果；当Analysis为False时，可能返回为null<br>注意：此字段可能返回 null，表示取不到有效值</p>
     * @deprecated
     */
    public $AnalysisResults;

    /**
     * @var string 唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
     */
    public $RequestId;

    /**
     * @param string $Context <p>新接口此字段失效，默认返回空字符串</p>
     * @param boolean $ListOver <p>日志查询结果是否全部返回，其中，“true”表示结果返回，“false”表示结果为返回</p>
     * @param boolean $Analysis <p>返回的是否为分析结果，其中，“true”表示返回分析结果，“false”表示未返回分析结果</p>
     * @param array $ColNames <p>如果Analysis为True，则返回分析结果的列名，否则为空<br>注意：此字段可能返回 null，表示取不到有效值。</p>
     * @param array $Results <p>日志查询结果；当Analysis为True时，可能返回为null<br>注意：此字段可能返回 null，表示取不到有效值</p>
     * @param array $AnalysisResults <p>日志分析结果；当Analysis为False时，可能返回为null<br>注意：此字段可能返回 null，表示取不到有效值</p>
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
        if (array_key_exists("Context",$param) and $param["Context"] !== null) {
            $this->Context = $param["Context"];
        }

        if (array_key_exists("ListOver",$param) and $param["ListOver"] !== null) {
            $this->ListOver = $param["ListOver"];
        }

        if (array_key_exists("Analysis",$param) and $param["Analysis"] !== null) {
            $this->Analysis = $param["Analysis"];
        }

        if (array_key_exists("ColNames",$param) and $param["ColNames"] !== null) {
            $this->ColNames = $param["ColNames"];
        }

        if (array_key_exists("Results",$param) and $param["Results"] !== null) {
            $this->Results = [];
            foreach ($param["Results"] as $key => $value){
                $obj = new AccessLogInfo();
                $obj->deserialize($value);
                array_push($this->Results, $obj);
            }
        }

        if (array_key_exists("AnalysisResults",$param) and $param["AnalysisResults"] !== null) {
            $this->AnalysisResults = [];
            foreach ($param["AnalysisResults"] as $key => $value){
                $obj = new AccessLogItems();
                $obj->deserialize($value);
                array_push($this->AnalysisResults, $obj);
            }
        }

        if (array_key_exists("RequestId",$param) and $param["RequestId"] !== null) {
            $this->RequestId = $param["RequestId"];
        }
    }
}
