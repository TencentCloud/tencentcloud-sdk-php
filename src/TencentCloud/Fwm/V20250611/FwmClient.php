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

namespace TencentCloud\Fwm\V20250611;

use TencentCloud\Common\AbstractClient;
use TencentCloud\Common\Profile\ClientProfile;
use TencentCloud\Common\Credential;
use TencentCloud\Fwm\V20250611\Models as Models;

/**
 * @method Models\CancelIgnorePolicyRiskResponse CancelIgnorePolicyRisk(Models\CancelIgnorePolicyRiskRequest $req) 取消忽略策略风险
 * @method Models\CreateAccountGroupResponse CreateAccountGroup(Models\CreateAccountGroupRequest $req) 创建账户组
 * @method Models\CreateAclTemplateResponse CreateAclTemplate(Models\CreateAclTemplateRequest $req) 创建一条共享地址模板。集团场景下由管理员创建，成功后模板持有于 admin_appid；创建时会同步在所有已开通 CFW 能力的成员账号(CfwCapable=1)上创建 CFW 副本用于规则引用；任一成员副本创建失败将回滚整个创建流程。类型受 Scope 约束：企业安全组(Scope=2)不支持域名模板(TmplType=5)。返回新模板 ID(fwmipt-/fwmdnt-/fwmpt- 前缀)。
 * @method Models\CreateAnalyzePolicyTaskResponse CreateAnalyzePolicyTask(Models\CreateAnalyzePolicyTaskRequest $req) 创建策略风险分析任务
 * @method Models\CreateEdgeAclRuleResponse CreateEdgeAclRule(Models\CreateEdgeAclRuleRequest $req) 向已有的互联网边界ACL规则组中添加规则。需要先创建规则组，然后通过此接口添加规则。
 * @method Models\CreateEdgeAclRuleGroupResponse CreateEdgeAclRuleGroup(Models\CreateEdgeAclRuleGroupRequest $req) 创建互联网边界ACL规则组，支持同时创建多条规则。Product 必须为 cfw_edge_acl。规则支持 IP、域名、参数模板、实例、标签等多种源/目标类型。
 * @method Models\CreateNatAclRuleResponse CreateNatAclRule(Models\CreateNatAclRuleRequest $req) 在已有规则组中添加NAT ACL规则
 * @method Models\CreateNatAclRuleGroupResponse CreateNatAclRuleGroup(Models\CreateNatAclRuleGroupRequest $req) 创建NAT ACL规则组（NAT边界防火墙规则组管理）
 * @method Models\CreateRuleGroupResponse CreateRuleGroup(Models\CreateRuleGroupRequest $req) 创建一个不含规则的规则组，归属产品由 Product 指定。规则组是四类防火墙产品共用的资源，落库于 fwm_rule_group 并以 product 字段区分归属；规则需另行通过 CreateSecurityGroupRule / CreateVpcAclRule / CreateNatAclRule / CreateEdgeAclRule 追加。规则组的查询/修改/删除已由 DescribeRuleGroup / DescribeRuleGroups / ModifyRuleGroup / DeleteRuleGroup 统一承载，本接口补齐创建侧，供 Terraform 等需要「建组」与「建规则」分离的资源模型使用。返回新规则组 ID（fwmrg- 前缀），初始 RuleCount 为 0。注意：创建空规则组同样计入规则组配额，且三墙（VPC/NAT/Edge）受预付费写门禁约束，企业安全组不受该门禁约束。
 * @method Models\CreateSecurityGroupRuleResponse CreateSecurityGroupRule(Models\CreateSecurityGroupRuleRequest $req) 规则组编辑时添加规则（规则组管理）
 * @method Models\CreateSecurityGroupRuleGroupResponse CreateSecurityGroupRuleGroup(Models\CreateSecurityGroupRuleGroupRequest $req) 创建规则组（规则组管理）
 * @method Models\CreateStrategyResponse CreateStrategy(Models\CreateStrategyRequest $req) 创建策略
 * @method Models\CreateVpcAclRuleResponse CreateVpcAclRule(Models\CreateVpcAclRuleRequest $req) 在已有规则组中添加VPC ACL规则
 * @method Models\CreateVpcAclRuleGroupResponse CreateVpcAclRuleGroup(Models\CreateVpcAclRuleGroupRequest $req) 创建VPC ACL规则组（VPC间防火墙规则组管理）
 * @method Models\DeleteAccountGroupResponse DeleteAccountGroup(Models\DeleteAccountGroupRequest $req) 删除账户组，账户组下有成员时不可删除
 * @method Models\DeleteAclTemplateResponse DeleteAclTemplate(Models\DeleteAclTemplateRequest $req) 删除一条共享地址模板。删除前会校验规则引用：若还有 ACL 规则或安全组规则引用该模板则拒绝删除，需先解除引用。删除成功后会同步清理所有成员账号侧的副本(边界防火墙场景直接删 CFW 副本；企业安全组场景标记关联策略 rule_status=3 待用户下发时同步)。
 * @method Models\DeleteEdgeAclRuleResponse DeleteEdgeAclRule(Models\DeleteEdgeAclRuleRequest $req) 批量删除互联网边界ACL规则。支持一次删除多条规则。
 * @method Models\DeleteNatAclRuleResponse DeleteNatAclRule(Models\DeleteNatAclRuleRequest $req) 删除NAT ACL规则
 * @method Models\DeleteRuleGroupResponse DeleteRuleGroup(Models\DeleteRuleGroupRequest $req) 删除规则组
 * @method Models\DeleteSecurityGroupRuleResponse DeleteSecurityGroupRule(Models\DeleteSecurityGroupRuleRequest $req) 删除规则（规则组管理）
 * @method Models\DeleteStrategyResponse DeleteStrategy(Models\DeleteStrategyRequest $req) 删除策略
 * @method Models\DeleteVpcAclRuleResponse DeleteVpcAclRule(Models\DeleteVpcAclRuleRequest $req) 删除VPC ACL规则
 * @method Models\DescribeAccountGroupsResponse DescribeAccountGroups(Models\DescribeAccountGroupsRequest $req) 获取账户组列表，支持分页和关键词搜索
 * @method Models\DescribeAclPriorityConfigResponse DescribeAclPriorityConfig(Models\DescribeAclPriorityConfigRequest $req) 查询当前账号的规则优先级生成方式。该配置为全账号级，同时作用于互联网边界、NAT 边界、VPC 边界与企业安全组四类规则组。从未配置过的账号返回默认值 auto，此时不落库；只有调用修改接口才会真正写入配置。
 * @method Models\DescribeAclTemplatesResponse DescribeAclTemplates(Models\DescribeAclTemplatesRequest $req) 分页查询共享地址模板列表，支持按可使用范围 Scope、模板类型 TmplType、名称/ID 关键字过滤。返回列表元素包含条目数与引用统计。
 * @method Models\DescribeEdgeAclRulesResponse DescribeEdgeAclRules(Models\DescribeEdgeAclRulesRequest $req) 查询指定规则组下的互联网边界ACL规则列表。支持分页和多种过滤条件。
 * @method Models\DescribeNatAclRulesResponse DescribeNatAclRules(Models\DescribeNatAclRulesRequest $req) 查询NAT ACL规则列表
 * @method Models\DescribeOrganMembersResponse DescribeOrganMembers(Models\DescribeOrganMembersRequest $req) 查询集团下所有纳管成员账号列表，支持分页、排序和多条件筛选，仅管理员可调用
 * @method Models\DescribeOrganSummaryResponse DescribeOrganSummary(Models\DescribeOrganSummaryRequest $req) 获取集团概览信息，包括集团名称、管理员信息、成员数量等
 * @method Models\DescribePolicyRiskAccountProductStatsResponse DescribePolicyRiskAccountProductStats(Models\DescribePolicyRiskAccountProductStatsRequest $req) 查询账号+产品维度风险统计，按账号分组返回各产品的体检策略数、待整改风险数、整改率、最近体检时间等信息，支持按账号名称/ID搜索以及仅看待整改、仅超时未体检筛选
 * @method Models\DescribeRiskAnalysisDetailsResponse DescribeRiskAnalysisDetails(Models\DescribeRiskAnalysisDetailsRequest $req) 获取实时分析风险详情
 * @method Models\DescribeRiskCategoryStatsResponse DescribeRiskCategoryStats(Models\DescribeRiskCategoryStatsRequest $req) 查询策略体检风险分类统计数据,包含各类风险的规则数量、处置状态、整改率等信息
 * @method Models\DescribeRiskListResponse DescribeRiskList(Models\DescribeRiskListRequest $req) 查询用户所有规则的策略问题
 * @method Models\DescribeRuleGroupsResponse DescribeRuleGroups(Models\DescribeRuleGroupsRequest $req) 查询规则组列表
 * @method Models\DescribeSecurityGroupRuleResponse DescribeSecurityGroupRule(Models\DescribeSecurityGroupRuleRequest $req) 查询规则详情（规则组管理）
 * @method Models\DescribeSecurityGroupRulesResponse DescribeSecurityGroupRules(Models\DescribeSecurityGroupRulesRequest $req) 查询规则组中规则列表接口
 * @method Models\DescribeStrategiesResponse DescribeStrategies(Models\DescribeStrategiesRequest $req) 查询策略列表
 * @method Models\DescribeStrategyResponse DescribeStrategy(Models\DescribeStrategyRequest $req) 查询策略详情
 * @method Models\DescribeStrategyAccountsResponse DescribeStrategyAccounts(Models\DescribeStrategyAccountsRequest $req) 查看防火墙管理规则下发账号列表
 * @method Models\DescribeStrategyDispatchStatusResponse DescribeStrategyDispatchStatus(Models\DescribeStrategyDispatchStatusRequest $req) 查询策略下发状态
 * @method Models\DescribeVpcAclRulesResponse DescribeVpcAclRules(Models\DescribeVpcAclRulesRequest $req) 查询VPC ACL规则列表
 * @method Models\DispatchStrategyResponse DispatchStrategy(Models\DispatchStrategyRequest $req) 下发策略
 * @method Models\IgnorePolicyRiskResponse IgnorePolicyRisk(Models\IgnorePolicyRiskRequest $req) 忽略策略问题
 * @method Models\ModifyAccountGroupResponse ModifyAccountGroup(Models\ModifyAccountGroupRequest $req) 修改账户组名称
 * @method Models\ModifyAclPriorityConfigResponse ModifyAclPriorityConfig(Models\ModifyAclPriorityConfigRequest $req) 修改当前账号的规则优先级生成方式。该配置为全账号级，同时作用于互联网边界、NAT 边界、VPC 边界与企业安全组四类规则组。切换为 auto 时，若存量序号不连续，系统会异步把全部规则组的序号重排为 1..N（顺序不变、数字改变），重排期间禁止修改规则；切换为 manual 不改写任何存量数据。仅集团管理员与委派管理员可调用。
 * @method Models\ModifyAclTemplateResponse ModifyAclTemplate(Models\ModifyAclTemplateRequest $req) 修改一条共享地址模板的名称、描述、内容等。内容变更会同步刷新所有已下发的成员账号副本(边界防火墙场景通过 CFW 内部接口 ModifyAddressTemplate；企业安全组场景标记关联策略 rule_status=3 待用户下发时同步)。修改不允许变更 TmplType 和 Scope。
 * @method Models\ModifyCfwManagedResponse ModifyCfwManaged(Models\ModifyCfwManagedRequest $req) 设置成员账号的云防火墙纳管状态
 * @method Models\ModifyCfwShareRoleResponse ModifyCfwShareRole(Models\ModifyCfwShareRoleRequest $req) 设置集团成员的云防火墙共享角色（sharer/user/none）。共享者全集团唯一；共享者→使用者禁止直接变更，需先将角色改为 none；设为使用者时必须指定共享者 SharerAppId。仅管理员可操作。
 * @method Models\ModifyEdgeAclRuleResponse ModifyEdgeAclRule(Models\ModifyEdgeAclRuleRequest $req) 修改互联网边界ACL规则。Rule 参数中必须包含 RuleId 用于指定要修改的规则。
 * @method Models\ModifyEdgeAclRuleSequenceResponse ModifyEdgeAclRuleSequence(Models\ModifyEdgeAclRuleSequenceRequest $req) 批量调整互联网边界ACL规则的执行顺序。Sequences 参数必须包含所有受影响的规则序号映射关系。
 * @method Models\ModifyMemberGroupResponse ModifyMemberGroup(Models\ModifyMemberGroupRequest $req) 设置成员所属账户组，GroupId为空字符串表示移出账户组
 * @method Models\ModifyNatAclRuleResponse ModifyNatAclRule(Models\ModifyNatAclRuleRequest $req) 修改NAT ACL规则
 * @method Models\ModifyNatAclRuleSequenceResponse ModifyNatAclRuleSequence(Models\ModifyNatAclRuleSequenceRequest $req) 调整NAT ACL规则优先级顺序
 * @method Models\ModifyRuleGroupResponse ModifyRuleGroup(Models\ModifyRuleGroupRequest $req) 修改规则组信息（规则组管理）
 * @method Models\ModifySecurityGroupRuleResponse ModifySecurityGroupRule(Models\ModifySecurityGroupRuleRequest $req) 修改规则（规则组管理）
 * @method Models\ModifySecurityGroupRuleSequenceResponse ModifySecurityGroupRuleSequence(Models\ModifySecurityGroupRuleSequenceRequest $req) 快速排序修改优先级
 * @method Models\ModifyStrategyResponse ModifyStrategy(Models\ModifyStrategyRequest $req) 修改策略信息
 * @method Models\ModifyStrategySequenceResponse ModifyStrategySequence(Models\ModifyStrategySequenceRequest $req) 快速排序修改策略优先级
 * @method Models\ModifyVpcAclRuleResponse ModifyVpcAclRule(Models\ModifyVpcAclRuleRequest $req) 修改VPC ACL规则
 * @method Models\ModifyVpcAclRuleSequenceResponse ModifyVpcAclRuleSequence(Models\ModifyVpcAclRuleSequenceRequest $req) 调整VPC ACL规则优先级顺序
 */

class FwmClient extends AbstractClient
{
    /**
     * @var string
     */
    protected $endpoint = "fwm.tencentcloudapi.com";

    /**
     * @var string
     */
    protected $service = "fwm";

    /**
     * @var string
     */
    protected $version = "2025-06-11";

    /**
     * @param Credential $credential
     * @param string $region
     * @param ClientProfile|null $profile
     * @throws TencentCloudSDKException
     */
    function __construct($credential, $region, $profile=null)
    {
        parent::__construct($this->endpoint, $this->version, $credential, $region, $profile);
    }

    public function returnResponse($action, $response)
    {
        $respClass = "TencentCloud"."\\".ucfirst("fwm")."\\"."V20250611\\Models"."\\".ucfirst($action)."Response";
        $obj = new $respClass();
        $obj->deserialize($response);
        return $obj;
    }
}
