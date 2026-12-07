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
namespace TencentCloud\Dts\V20211206\Models;
use TencentCloud\Common\AbstractModel;

/**
 * DescribeMigrateAccountList请求参数结构体
 *
 * @method string getJobId() 获取<p>任务ID</p>
 * @method void setJobId(string $JobId) 设置<p>任务ID</p>
 * @method string getAccount() 获取<p>账号</p>
 * @method void setAccount(string $Account) 设置<p>账号</p>
 * @method integer getLimit() 获取<p>分页</p>
 * @method void setLimit(integer $Limit) 设置<p>分页</p>
 * @method integer getOffset() 获取<p>页大小</p>
 * @method void setOffset(integer $Offset) 设置<p>页大小</p>
 */
class DescribeMigrateAccountListRequest extends AbstractModel
{
    /**
     * @var string <p>任务ID</p>
     */
    public $JobId;

    /**
     * @var string <p>账号</p>
     */
    public $Account;

    /**
     * @var integer <p>分页</p>
     */
    public $Limit;

    /**
     * @var integer <p>页大小</p>
     */
    public $Offset;

    /**
     * @param string $JobId <p>任务ID</p>
     * @param string $Account <p>账号</p>
     * @param integer $Limit <p>分页</p>
     * @param integer $Offset <p>页大小</p>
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
        if (array_key_exists("JobId",$param) and $param["JobId"] !== null) {
            $this->JobId = $param["JobId"];
        }

        if (array_key_exists("Account",$param) and $param["Account"] !== null) {
            $this->Account = $param["Account"];
        }

        if (array_key_exists("Limit",$param) and $param["Limit"] !== null) {
            $this->Limit = $param["Limit"];
        }

        if (array_key_exists("Offset",$param) and $param["Offset"] !== null) {
            $this->Offset = $param["Offset"];
        }
    }
}
