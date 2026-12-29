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
namespace TencentCloud\Fwm\V20250611\Models;
use TencentCloud\Common\AbstractModel;

/**
 * DescribeSecurityGroupRules返回参数结构体
 *
 * @method array getRules() 获取规则列表
 * @method void setRules(array $Rules) 设置规则列表
 * @method integer getTotalCount() 获取总数
 * @method void setTotalCount(integer $TotalCount) 设置总数
 * @method integer getAllTotalCount() 获取不过滤的规则总数
 * @method void setAllTotalCount(integer $AllTotalCount) 设置不过滤的规则总数
 * @method string getOccupiedBitmap() 获取已占用优先级位图，Base64 编码。解码后第 N 位（bit 0 起）为 1 表示优先级 N+1 已被占用：第 1 字节的 bit0 对应优先级 1，bit7 对应优先级 8，第 2 字节的 bit0 对应优先级 9，依此类推。长度 = ceil(最大优先级 / 8) 字节，超出位图长度的优先级视为空闲；空串表示该作用域下没有规则。该字段供前端在用户输入优先级时即时提示冲突。系统自动分配模式下同样返回，前端可忽略。作用域：互联网边界/NAT 边界按「规则组+方向」，VPC 边界/企业安全组按「规则组」。
 * @method void setOccupiedBitmap(string $OccupiedBitmap) 设置已占用优先级位图，Base64 编码。解码后第 N 位（bit 0 起）为 1 表示优先级 N+1 已被占用：第 1 字节的 bit0 对应优先级 1，bit7 对应优先级 8，第 2 字节的 bit0 对应优先级 9，依此类推。长度 = ceil(最大优先级 / 8) 字节，超出位图长度的优先级视为空闲；空串表示该作用域下没有规则。该字段供前端在用户输入优先级时即时提示冲突。系统自动分配模式下同样返回，前端可忽略。作用域：互联网边界/NAT 边界按「规则组+方向」，VPC 边界/企业安全组按「规则组」。
 * @method string getRequestId() 获取唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 * @method void setRequestId(string $RequestId) 设置唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 */
class DescribeSecurityGroupRulesResponse extends AbstractModel
{
    /**
     * @var array 规则列表
     */
    public $Rules;

    /**
     * @var integer 总数
     */
    public $TotalCount;

    /**
     * @var integer 不过滤的规则总数
     */
    public $AllTotalCount;

    /**
     * @var string 已占用优先级位图，Base64 编码。解码后第 N 位（bit 0 起）为 1 表示优先级 N+1 已被占用：第 1 字节的 bit0 对应优先级 1，bit7 对应优先级 8，第 2 字节的 bit0 对应优先级 9，依此类推。长度 = ceil(最大优先级 / 8) 字节，超出位图长度的优先级视为空闲；空串表示该作用域下没有规则。该字段供前端在用户输入优先级时即时提示冲突。系统自动分配模式下同样返回，前端可忽略。作用域：互联网边界/NAT 边界按「规则组+方向」，VPC 边界/企业安全组按「规则组」。
     */
    public $OccupiedBitmap;

    /**
     * @var string 唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
     */
    public $RequestId;

    /**
     * @param array $Rules 规则列表
     * @param integer $TotalCount 总数
     * @param integer $AllTotalCount 不过滤的规则总数
     * @param string $OccupiedBitmap 已占用优先级位图，Base64 编码。解码后第 N 位（bit 0 起）为 1 表示优先级 N+1 已被占用：第 1 字节的 bit0 对应优先级 1，bit7 对应优先级 8，第 2 字节的 bit0 对应优先级 9，依此类推。长度 = ceil(最大优先级 / 8) 字节，超出位图长度的优先级视为空闲；空串表示该作用域下没有规则。该字段供前端在用户输入优先级时即时提示冲突。系统自动分配模式下同样返回，前端可忽略。作用域：互联网边界/NAT 边界按「规则组+方向」，VPC 边界/企业安全组按「规则组」。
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
        if (array_key_exists("Rules",$param) and $param["Rules"] !== null) {
            $this->Rules = [];
            foreach ($param["Rules"] as $key => $value){
                $obj = new SecGroupRuleResp();
                $obj->deserialize($value);
                array_push($this->Rules, $obj);
            }
        }

        if (array_key_exists("TotalCount",$param) and $param["TotalCount"] !== null) {
            $this->TotalCount = $param["TotalCount"];
        }

        if (array_key_exists("AllTotalCount",$param) and $param["AllTotalCount"] !== null) {
            $this->AllTotalCount = $param["AllTotalCount"];
        }

        if (array_key_exists("OccupiedBitmap",$param) and $param["OccupiedBitmap"] !== null) {
            $this->OccupiedBitmap = $param["OccupiedBitmap"];
        }

        if (array_key_exists("RequestId",$param) and $param["RequestId"] !== null) {
            $this->RequestId = $param["RequestId"];
        }
    }
}
