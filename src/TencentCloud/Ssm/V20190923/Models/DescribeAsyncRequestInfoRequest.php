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
namespace TencentCloud\Ssm\V20190923\Models;
use TencentCloud\Common\AbstractModel;

/**
 * DescribeAsyncRequestInfo请求参数结构体
 *
 * @method integer getFlowID() 获取<p>异步任务ID号</p>
 * @method void setFlowID(integer $FlowID) 设置<p>异步任务ID号</p>
 * @method string getOwnerUin() 获取<p>异步任务所属凭据的腾讯云主账号 UIN。</p><p>参数格式：规范的十进制主账号 UIN 字符串。</p><p>不传或传入当前账号 UIN 时，查询当前账号的任务；查询其他账号的任务时，需指定任务所属账号，并满足集团账号关系、管理角色及权限校验。</p>
 * @method void setOwnerUin(string $OwnerUin) 设置<p>异步任务所属凭据的腾讯云主账号 UIN。</p><p>参数格式：规范的十进制主账号 UIN 字符串。</p><p>不传或传入当前账号 UIN 时，查询当前账号的任务；查询其他账号的任务时，需指定任务所属账号，并满足集团账号关系、管理角色及权限校验。</p>
 */
class DescribeAsyncRequestInfoRequest extends AbstractModel
{
    /**
     * @var integer <p>异步任务ID号</p>
     */
    public $FlowID;

    /**
     * @var string <p>异步任务所属凭据的腾讯云主账号 UIN。</p><p>参数格式：规范的十进制主账号 UIN 字符串。</p><p>不传或传入当前账号 UIN 时，查询当前账号的任务；查询其他账号的任务时，需指定任务所属账号，并满足集团账号关系、管理角色及权限校验。</p>
     */
    public $OwnerUin;

    /**
     * @param integer $FlowID <p>异步任务ID号</p>
     * @param string $OwnerUin <p>异步任务所属凭据的腾讯云主账号 UIN。</p><p>参数格式：规范的十进制主账号 UIN 字符串。</p><p>不传或传入当前账号 UIN 时，查询当前账号的任务；查询其他账号的任务时，需指定任务所属账号，并满足集团账号关系、管理角色及权限校验。</p>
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
        if (array_key_exists("FlowID",$param) and $param["FlowID"] !== null) {
            $this->FlowID = $param["FlowID"];
        }

        if (array_key_exists("OwnerUin",$param) and $param["OwnerUin"] !== null) {
            $this->OwnerUin = $param["OwnerUin"];
        }
    }
}
