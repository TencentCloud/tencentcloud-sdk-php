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
namespace TencentCloud\Makers\V20261113\Models;
use TencentCloud\Common\AbstractModel;

/**
 * ExecuteDatabaseStatement返回参数结构体
 *
 * @method string getDatabaseId() 获取<p>平台托管 PostgreSQL 的库 ID。</p>
 * @method void setDatabaseId(string $DatabaseId) 设置<p>平台托管 PostgreSQL 的库 ID。</p>
 * @method string getScope() 获取<p>实际执行范围，回显 ADMIN。</p>
 * @method void setScope(string $Scope) 设置<p>实际执行范围，回显 ADMIN。</p>
 * @method string getCommand() 获取<p>最后一条语句的 PostgreSQL 命令标签。</p>
 * @method void setCommand(string $Command) 设置<p>最后一条语句的 PostgreSQL 命令标签。</p>
 * @method integer getRowCount() 获取<p>最后一条语句影响或返回的行数。</p>
 * @method void setRowCount(integer $RowCount) 设置<p>最后一条语句影响或返回的行数。</p>
 * @method string getRows() 获取<p>最后一条语句的行结果，JSON 数组字符串。</p>
 * @method void setRows(string $Rows) 设置<p>最后一条语句的行结果，JSON 数组字符串。</p>
 * @method boolean getTruncated() 获取<p>最后一条语句的结果是否截断。</p>
 * @method void setTruncated(boolean $Truncated) 设置<p>最后一条语句的结果是否截断。</p>
 * @method string getResults() 获取<p>逐条结果的 JSON 数组字符串；解码后的 Rows 是数组。</p>
 * @method void setResults(string $Results) 设置<p>逐条结果的 JSON 数组字符串；解码后的 Rows 是数组。</p>
 * @method string getRequestId() 获取唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 * @method void setRequestId(string $RequestId) 设置唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 */
class ExecuteDatabaseStatementResponse extends AbstractModel
{
    /**
     * @var string <p>平台托管 PostgreSQL 的库 ID。</p>
     */
    public $DatabaseId;

    /**
     * @var string <p>实际执行范围，回显 ADMIN。</p>
     */
    public $Scope;

    /**
     * @var string <p>最后一条语句的 PostgreSQL 命令标签。</p>
     */
    public $Command;

    /**
     * @var integer <p>最后一条语句影响或返回的行数。</p>
     */
    public $RowCount;

    /**
     * @var string <p>最后一条语句的行结果，JSON 数组字符串。</p>
     */
    public $Rows;

    /**
     * @var boolean <p>最后一条语句的结果是否截断。</p>
     */
    public $Truncated;

    /**
     * @var string <p>逐条结果的 JSON 数组字符串；解码后的 Rows 是数组。</p>
     */
    public $Results;

    /**
     * @var string 唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
     */
    public $RequestId;

    /**
     * @param string $DatabaseId <p>平台托管 PostgreSQL 的库 ID。</p>
     * @param string $Scope <p>实际执行范围，回显 ADMIN。</p>
     * @param string $Command <p>最后一条语句的 PostgreSQL 命令标签。</p>
     * @param integer $RowCount <p>最后一条语句影响或返回的行数。</p>
     * @param string $Rows <p>最后一条语句的行结果，JSON 数组字符串。</p>
     * @param boolean $Truncated <p>最后一条语句的结果是否截断。</p>
     * @param string $Results <p>逐条结果的 JSON 数组字符串；解码后的 Rows 是数组。</p>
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
        if (array_key_exists("DatabaseId",$param) and $param["DatabaseId"] !== null) {
            $this->DatabaseId = $param["DatabaseId"];
        }

        if (array_key_exists("Scope",$param) and $param["Scope"] !== null) {
            $this->Scope = $param["Scope"];
        }

        if (array_key_exists("Command",$param) and $param["Command"] !== null) {
            $this->Command = $param["Command"];
        }

        if (array_key_exists("RowCount",$param) and $param["RowCount"] !== null) {
            $this->RowCount = $param["RowCount"];
        }

        if (array_key_exists("Rows",$param) and $param["Rows"] !== null) {
            $this->Rows = $param["Rows"];
        }

        if (array_key_exists("Truncated",$param) and $param["Truncated"] !== null) {
            $this->Truncated = $param["Truncated"];
        }

        if (array_key_exists("Results",$param) and $param["Results"] !== null) {
            $this->Results = $param["Results"];
        }

        if (array_key_exists("RequestId",$param) and $param["RequestId"] !== null) {
            $this->RequestId = $param["RequestId"];
        }
    }
}
